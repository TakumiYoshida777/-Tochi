<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

use App\Console\Scraping\DataRow\AtHomeDataRow;
use App\Console\Scraping\DataRow\SuumoDataRow;
use App\Console\Scraping\DataRegister\ScrapingDataRegister;
use App\Console\Scraping\Services\ScrapingDataStoreService;
use App\Models\Property;
use App\Models\PropertyStatus;
use App\Models\Scraping as ScrapingModel;
use App\Models\ScrapingLog;
use App\Models\ScrapingPublish;
use Illuminate\Support\Facades\DB;



/**
 *
 * Relations effected data.
 *  - SuumoDataRow class
 *  - AtHomeDataRow class
 *  -
 */
class ScrapingCommand extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scraping:getdata';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    // Scraping URL
    const BASE_URL = "https://dataapi.octoparse.com/";
    const URL_GET_TOKEN = "token";
    const URL_GET_GROUP = "api/TaskGroup";
    const URL_GET_TASK_LIST = "api/Task";
    const URL_GET_DATA = "api/alldata/GetDataOfTaskByOffset";
    const URL_DELETE_DATA = "api/task/RemoveDataByTaskId";

    // Form method
    const POST = "POST";
    const GET = "GET";
    const DATA_SIZE = 100;

    // The active scraping group data
    private $activeGroups = null;

    // The Data Store passed to this class
    // Data Store also holds the Prop Data
    private $dataStore = null;

    // Prop Data container. It contains various data
    // including the scraping group, task, publisher etc
    private $propData = null;

    // The Octoparse access token
    private $accessToken = "";
    private $refreshToken = "";

    // The request client
    private $client;

    // Simulated request history
    private $lastSimulatedRequest = null;

    // The total data of each task
    private $totalData = 0;

    // The iteration counter of each request done by the loop
    private $requestCounter = 0;

    // The default Chatwork message indent
    private $indent = '--';

    private $isTokenExpired = true;


    // Constructor
    public function __construct()
    {
        parent::__construct();

        // Compose and assign the active scraping groups
        $this->dataStore = new ScrapingDataStoreService();
        $this->activeGroups = $this->dataStore->composeActiveScrapingGroups();

        // Initiate empty last simulated request
        $this->lastSimulatedRequest = (object) [
            'group'   => null,
            'task'    => null,
            'counter' => 0
        ];
    }

    // Execute the console command
    public function handle()
    {

        ini_set("memory_limit", "-1");

        // Log the starting process
        sendChatworkNewLine();
        sendMessageViaChatwork('Started the scraping process.');
        Log::info("Execute scraping:getdata");

        try {

            // Create the Guzzle client
            $this->client = new \GuzzleHttp\Client([
                'base_uri' => self::BASE_URL,
                'curl' => [
                    CURLOPT_SSLVERSION => CURL_SSLVERSION_TLSv1_2,
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_SSL_CIPHER_LIST => 'AES256-SHA',
                ],
            ]);

            // Get the access token
            $responseData = $this->getOctoparseToken();
            if ($responseData === "") {
                Log::info(Carbon::now() . "Could not get the access token from Octoparse");
                return;
            }
            $this->accessToken = $responseData->access_token;
            $this->refreshToken = $responseData->refresh_token;
            Log::info("GET TOKEN FIRST" . json_encode($responseData, JSON_PRETTY_PRINT));

            // Get the group collection
            $scrapingGroups = $this->getGroupCollection();
            // JSON log the group list
            printAsJSON($scrapingGroups, 'group/grouplist.json');

            // Verify atleast one activeGroup is present in the Octoparse group list
            $isVerified = $this->dataStore->verifyActiveGroups($this->activeGroups, $scrapingGroups);

            // When verified, loop and process each scraping group
            if ($isVerified) foreach ($scrapingGroups as $group) {
                $this->processGroup($group);
            }

            // Otherwise when not verified, exit early
            else sendMessageViaChatwork('No valid group found. Stoping the process.');

            // [Scraping: Finish Status] Assign properties FINISH_PUBLISH status if all urls are invalid
            $this->scrapingFinishStatus();
        }

        // On exception
        catch (\Exception $exception) {

            // Send chat to chatwork if failing in function
            sendMessageOfErrorReport("scraping:getdata", $exception);
        }

        // Log the finished state
        sleep(5); // Sleep for 3 seconds. Chatwork API has the request limit
        Log::info("Finish scraping:getdata");
        sendMessageViaChatwork('Finished the scraping.');
    }

    // Process the scraping group
    private function processGroup($group)
    {

        // Group ID and name
        $groupID = $group->taskGroupId ?? null;
        $groupName = $group->taskGroupName ?? null;

        // Skip the group if NOT in the active scraping-group list
        if (!$this->activeGroups->contains($groupName)) return;

        // Get the task collection of the current group
        $scrapingTasks = $this->getTaskCollection($groupID);

        // JSON log the task list
        $filename = "group/{$groupName}/tasklist.json";
        printAsJSON($scrapingTasks, $filename);

        // If the group has tasks, loop and process each task
        if (!$scrapingTasks->isEmpty()) {
            foreach ($scrapingTasks as $task) {
                $this->processTask($task, $group);
            }
        }

        // Otherwise, send a notification log
        else {
            $messages[] = "{$this->indent} This group does not have any task available";
            sendMessageViaChatworkScrapingGroup($this->dataStore->logPrefix, $messages);
        }
    }

    // Process the scraping task within a scraping group
    private function processTask($task, $group)
    {

        // Grouped message container
        $messages = array();

        // Initiate the Data Store and compose the Prop Data
        $this->dataStore = new ScrapingDataStoreService();
        $this->propData = $this->dataStore->composePropData($group, $task);
        $dataStore = $this->dataStore;

        // Exit if publisher is empty
        if (empty($this->propData->publisher)) return;

        // Exit if the publisher is not active
        if (!$this->dataStore->verifyActivePublisher()) return;

        // Exit if the task is not active
        if (!$this->dataStore->verifyActiveTask()) return;


        //// Start processing the task ////

        // Print separator line
        sendChatworkSeparator();

        // The task data
        $taskID = $this->propData->task->id ?? null;
        $taskName = $this->propData->task->name ?? null;

        // The group data
        $groupName = $this->propData->group->name ?? null;

        // The publisher data
        $publisher = $this->propData->publisher;
        $publisherName = $publisher->name ?? null;

        // The scraping data registry
        $scrapingRegistry = new ScrapingDataRegister();

        // Compose new task log
        sleep(3); // Sleep for 3 seconds. Chatwork API has the request limit
        \Log::info("-------------------Start Task :" . $taskName . " taskId:" . $taskID . " -----------------------");
        $messages[] = "{$this->indent} Starting new task";
        $messages[] = "{$this->indent} -- Task ID: {$taskID}";
        $messages[] = "{$this->indent} -- Task Name: {$taskName}";
        $messages[] = "{$this->indent} -- Group Name: {$groupName}";
        sleep(3); // Sleep for another 3 seconds

        // Counter reset
        $this->totalData = 0;           // Reset the total data
        $this->requestCounter = 0;      // Reset the request-counter for each new task

        // We are about to start requesting the Octoparse data
        // Do a beacon request to find the total data
        // -------------------------------------------------------------------------
        $offset = 0;
        $size = 1;
        $silent = true;
        $beacon = $this->getScrapingData($taskID, $offset, $size, $silent);

        // JSON Log the beacon response
        // -------------------------------------------------------------------------
        $time = time();
        $filename = "beacon/{$publisherName}--{$taskID}--{$time}.json";
        printAsJSON($beacon, $filename);
        // -------------------------------------------------------------------------

        // Get the total data and append the log
        // -------------------------------------------------------------------------
        $this->totalData = $beacon->data->total ?? 0;
        $formattedTotalData = number_format($this->totalData);

        // When data found
        if ($this->totalData) $messages[] = "{$this->indent} Total of {$formattedTotalData} Scraping data found.";

        // Otherwise when nothing found
        else {

            // Append empty data message
            $message = "{$this->indent} No data found.";

            // If the task is invalid
            $hasErrorResponse = !empty($beacon->error);
            $isTaskInvalid = $hasErrorResponse && $beacon->error == 'taskid_error';

            // Replace the message with invalid taskID warning
            if ($isTaskInvalid) $message = "{$this->indent} [WARNING] No data found. The task ID seems to be invalid.";

            // Push the message
            $messages[] = $message;
        }
        // -------------------------------------------------------------------------

        // Send the grouped message
        sendMessageViaChatworkScrapingGroup($dataStore->logPrefix, $messages);

        // If nothing found, skip the task
        if (!$this->totalData) return;


        // Do the remote request in undetermined loop
        // Loop until we cannot find any more data
        // -------------------------------------------------------------------------
        $offset = 0; // Will be populated with the response offset
        while ($offset >= 0) {
            // Fetch the Octoparse data
            // This will set $offset as -1 WHEN no more data can be found
            // $offset = -1 will break the loop

            $offset = $this->requestScrapingData(
                $scrapingRegistry,
                $offset
            );

            // Increment the iteration counter
            $this->requestCounter++;
        }
        // -------------------------------------------------------------------------


        // Start the data storing process
        $dayOfWeek = null;
        $result = $scrapingRegistry->dataRegister($dayOfWeek, $dataStore);
        // -------------------------------------------------------------------------

        if (!$result) {
            Log::info("ERROR at data register funciton." . Carbon::now());
            if (!app()->isLocal()) {
                $message = "{$this->indent} " . config('chatwork.message_site_dataformat_is_changed') . ' Please check log file.';
                sendMessageViaChatworkScrapingReport($dataStore->logPrefix, $message);
            }
            return;
        }
        // [If local testing] Remove octoparseData.
        if (!app()->isLocal()) {
            $this->removeOctoparseData($taskID);
        }
        // $this->removeOctoparseData($taskID);
    }

    /**
     * [About return value]
     * Please break loop if this method return -1.
     * If not, please call this method again and take over returned offset value.
     */
    private function requestScrapingData($registry, $offset)
    {

        // Prop Data and Data Store
        $propData = $this->propData;
        $dataStore = $this->dataStore;

        // Request size
        $pageSize = self::DATA_SIZE;

        // When simulating request
        $isRequestSimulated = app()->isLocal() && env('SCRAPING_SIMULATE_REQUEST');
        if ($isRequestSimulated) $pageSize = env('SCRAPING_SIMULATE_REQUEST_SIZE');

        // When debugging and skipping the request
        $isSkippingRequest = app()->isLocal() && env('SCRAPING_SKIP_REMOTE_REQUEST');
        if ($isSkippingRequest) $pageSize = 1;

        // Parsed data
        $taskID = $this->propData->task->id ?? null;

        // Fetch the Octoparse data
        $response = $this->getScrapingData($taskID, $offset, $pageSize);

        // Condition helpers
        $hasResponseData = !empty($response->data);
        $isLastPage = $hasResponseData && $response->data->restTotal === 0;
        $isDataEmpty = $hasResponseData && $response->data->total === 0 || empty($response->data->dataList);

        // On empty response
        if ($isDataEmpty) {
            $message = "{$this->indent} No scraping data found, stoping the process. Task ID: {$taskID}";
            sendMessageViaChatworkScrapingReport($dataStore->logPrefix, $message);
            return -1; // Return early
        }

        // Process the data list
        foreach ($response->data->dataList as $index => $data) {

            // Data row handler
            $dataRow = new $propData->publisher->handler();

            // Parse the result data
            $isSuccess = $dataRow->convertFromScrapingData($data);

            // When not succeed, log an error
            if (!$isSuccess) {

                // Create laravel log
                Log::info("ERROR at data convert function" . Carbon::now() . print_r($data, true));

                // Send Chatwork log
                // $error = config('chatwork.message_site_layout_is_changed');
                // $message = "{$this->indent} [WARNING] - $error";
                // sendMessageViaChatworkScrapingReport( $dataStore->logPrefix, $message );

                // Skip to the next iteration
                continue;
            }

            // Print JSON the parsed item
            printAsJSON($dataRow, 'parsed/' . time() . '.json');

            // Find the task frequency and property-type from the first data found
            if (!$index) $dataStore->updatePropData($dataRow);

            // Append the data
            $registry->addData($dataRow);

            // Local debugging
            // Limiting to only 1 request, exit after the 1st iteration
            if ($isSkippingRequest) {
                $isLastPage = true;
                break;
            }
        }

        // If this is the last block of data
        if ($isLastPage) {

            // Log request finished
            $message = "{$this->indent} Request finished - Task ID: {$taskID}";
            sendMessageViaChatworkScrapingReport($dataStore->logPrefix, $message);

            // Print separator line
            sendChatworkSeparator();

            // Return the exit code
            return -1;
        }

        // Otherwise, return the passed offset
        $offset = $response->data->offset;
        return $offset;
    }

    /** *********************************************************************************
     * Requesting token methods.
     * [note] since it depend on $this->client, not static.
     * **********************************************************************************
     */

    /**
     * Use Octopare Api
     */
    private function getOctoparseToken()
    {
        $headers = [
            'Content-Type' => 'application/x-www-form-urlencoded',
        ];

        $body = [
            'username' => config('app.OCTOPARSE_USER'),
            'password' => config('app.OCTOPARSE_PASSWORD'),
            'grant_type' => 'password',
        ];

        try {
            return $this->requestAPI(self::URL_GET_TOKEN, self::POST, $headers, $body);
        } catch (\Exception $e) {
            return Log::info("Error getToken" . Carbon::now() . print_r($e, true));
            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            $message = "{$this->indent} [ERROR] - Unable to get the Octoparse token";
            sendMessageOfErrorReport($message, $e);
            //------------------------------------------------------
        }
    }

    private function octoparseRefreshToken()
    {
        $headers = [
            'Content-Type' => 'application/json,text/json',
        ];

        $body = [
            'username' => config('app.OCTOPARSE_USER'),
            'password' => config('app.OCTOPARSE_PASSWORD'),
            'refresh_token' => $this->refreshToken,
            'grant_type' => 'refresh_token',
        ];

        try {
            return $this->requestAPI(self::URL_GET_TOKEN, self::POST, $headers, $body);
        } catch (\Exception $e) {
            return Log::info("Error get refresh token" . Carbon::now() . print_r($e, true));
            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            $message = "{$this->indent} [ERROR] - Unable to get the Octoparse refresh token";
            sendMessageOfErrorReport($message, $e);
            //------------------------------------------------------
        }
    }

    // Get the simulated-group data from the JSON file
    private function getSimulatedGroupData()
    {

        // Run only in Local and ENV is set true
        $isGroupSimulated = app()->isLocal() && env('SCRAPING_SIMULATE_GROUP');
        if (!$isGroupSimulated) return;

        // Initiate the scraping storage disk
        $storage = Storage::disk('scraping');
        $groupDirectory = env('SCRAPING_SIMULATE_GROUP_DIRECTORY') ?? 'group-example';

        // Find out if above group exists
        $groupExists = $storage->exists($groupDirectory);
        if ($groupExists) {

            // Get all files within the folder
            // And sort them by the filename
            $files = collect($storage->files($groupDirectory))->sort();

            // Check if files empty
            if (!$files->isEmpty()) {

                $filePath = $files->get(0); // Get the firs found file
                $fileContent = $storage->get($filePath); // Get the content

                // Return the JSON content
                if ($fileContent) return json_decode($fileContent);
            }
        }

        // Return empty data
        return (object) array('data' => []);
    }

    // Get the group collection
    private function getGroupCollection()
    {
        try {

            // The result
            $result = collect();

            // When the group-list is simulated
            $isGroupSimulated = app()->isLocal() && env('SCRAPING_SIMULATE_GROUP');
            if ($isGroupSimulated) {

                // Get and return the simulated-group data
                $simulated = $this->getSimulatedGroupData();
                if (!empty($simulated->data)) $result = collect($simulated->data);
            }

            // Otherwise
            else {

                // The request header
                $headers = [
                    'Content-Type' => 'application/json,text/json',
                    'Authorization' => 'bearer ' . $this->accessToken,
                ];
                // Do the actual API request and return the result
                $response = $this->requestAPI(self::URL_GET_GROUP, self::GET, $headers);

                if (!empty($response->data)) $result = collect($response->data);
            }

            // Return the result
            return $result;
        }

        // Log the exception
        catch (\Exception $exception) {
            return Log::info("Error getGroupCollection" . Carbon::now() . print_r($exception->getMessage(), true));
            sendMessageOfErrorReport("ScrapingCommand (getGroupCollection Function), ", $exception);
        }
    }

    // Get the task collection within a group ID
    private function getTaskCollection($groupID)
    {
        try {

            // The result container
            $result = collect();

            // When the group-list is simulated
            $isGroupSimulated = app()->isLocal() && env('SCRAPING_SIMULATE_GROUP');
            if ($isGroupSimulated) {

                // Get simulated-group data
                $simulatedGroup = $this->getSimulatedGroupData();
                if (!empty($simulatedGroup->data)) {

                    // Convert to collection
                    $groupList = collect($simulatedGroup->data);

                    // Find the task-list by the group ID
                    $targetGroup = $groupList->first(function ($group) use ($groupID) {
                        return $group->taskGroupId == $groupID;
                    });

                    // If target group is found and the tasks are not empty
                    if ($targetGroup && !empty($targetGroup->taskList->data)) {
                        $result = collect($targetGroup->taskList->data);
                    }
                }
            }

            // Otherwise
            else {

                // The request header
                $headers = [
                    'Content-Type' => 'application/json,text/json',
                    'Authorization' => 'bearer ' . $this->accessToken,
                ];

                // The target URL
                $url = self::URL_GET_TASK_LIST . '?taskGroupId=' . $groupID;

                // Do the actual API request and return the result
                $response = $this->requestAPI($url, self::GET, $headers);
                if (!empty($response->data)) $result = collect($response->data);
            }

            // Return the result
            return $result;
        }

        // Log the exception
        catch (\Exception $exception) {
            return Log::info("Error getTaskCollection" . Carbon::now() . print_r($exception, true));
            sendMessageOfErrorReport("ScrapingCommand (getTaskCollection Function),", $exception);
        }
    }

    // Calculate and log the scraping-request progress
    private function logScrapingRequest($size, $url)
    {

        // The Data Store
        $dataStore = $this->dataStore;

        // The current request chunk
        $total = $this->totalData;
        $current = ($this->requestCounter * $size) + $size;
        if ($total <= $current) $current = $total;

        // The progress percentage
        if ($total !== 0) {      //to avoid divide by zero error
            $progress = round(($current / $total) * 100);
        } else {
            $progress = 100;
        }

        // Turn to number-formatted values
        $totalNumber = number_format($total);
        $currentNumber = number_format($current);

        // Compose the message
        $messages = array();
        $messages[] = "{$this->indent} Requesting data - {$currentNumber} of {$totalNumber} ({$progress}%)";
        $messages[] = "{$this->indent} [GET] {$url}";

        // Send the grouped message
        sendMessageViaChatworkScrapingGroup($dataStore->logPrefix, $messages);
    }

    /**
     * Do API block request
     * $silent - Setting this to true, will temporarily disable the logging (used by the beacon request)
     */
    private function getScrapingData($taskID, $offset, $size, $isBeacon = false)
    {

        // The publisher data
        $publisher = $this->propData->publisher;
        $publisherName = $publisher->name ?? null;

        // The request Header
        $headers = [
            'Content-Type' => 'application/json,text/json',
            'Authorization' => 'bearer ' . $this->accessToken,
        ];

        // The request URL
        $url = self::URL_GET_DATA . "?taskId={$taskID}&size={$size}&offset={$offset}";

        // If this is not a beacon request, print the log
        if (!$isBeacon) {
            $this->logScrapingRequest($size, $url);
        }

        try {

            // Request simulation
            $isRequestSimulated = app()->isLocal() && env('SCRAPING_SIMULATE_REQUEST') ?? false;

            // Do the request
            if ($isRequestSimulated) $response = $this->simulateRequest($publisherName, $taskID, $isBeacon);
            else $response = $this->requestAPI($url, self::GET, $headers);

            // if request token expired, refresh the token and try again
            if ($this->isTokenExpired == true) {
                $messageUnauthorize = "Unauthorized to get data" . PHP_EOL . "Refreshing Access Token...";
                sendMessageViaChatworkScrapingReport($this->propData->publisher->name, $messageUnauthorize);
                $tryRefreshToken = $this->octoparseRefreshToken();

                // assign new access_token and refresh_token
                $this->accessToken = $tryRefreshToken->access_token;
                $this->refreshToken = $tryRefreshToken->refresh_token;
                Log::info("REFRESH TOKEN" . json_encode($tryRefreshToken, JSON_PRETTY_PRINT));

                // try get octoparse data again
                $messageTryRemoveData = "Try to get data again after refreshing access token";
                sendMessageViaChatworkScrapingReport($this->propData->publisher->name, $messageTryRemoveData);

                // make sure headers is updated with new access_token
                $headers = [
                    'Content-Type' => 'application/json,text/json',
                    'Authorization' => 'bearer ' . $this->accessToken,
                ];

                if ($isRequestSimulated) {
                    $response = $this->simulateRequest($publisherName, $taskID, $isBeacon);
                } else {
                    $response = $this->requestAPI($url, self::GET, $headers);
                }
            }

            // JSON debugging
            if (!$isBeacon) {

                // Get the current data block
                $current = $offset + $size;
                $total = $this->totalData;
                if ($total <= $current) $current = $total;
                $current = str_pad($current, 10, "0", STR_PAD_LEFT);

                // Compose the filename and print the JSON
                $filename = "{$publisherName}--{$taskID}--{$current}.json";
                printAsJSON($response, $filename);
            }

            // Return the response
            return $response;
        }

        // Log the exception
        catch (\Exception $e) {
            $now = Carbon::now()->format('Ymdhis');
            $logDirectoryPath = storage_path('logs');

            if (!file_exists($logDirectoryPath)) {
                mkdir($logDirectoryPath, 0777, true);
            }

            $logFilePath = "{$logDirectoryPath}/{$now}.txt";

            // 例外から必要な情報を取得
            $errorMessage = "Error message: " . $e->getMessage();
            $errorFile = "In file: " . $e->getFile();
            $errorLine = "On line: " . $e->getLine();

            // ログに書き込む内容
            $logContent = "{$errorMessage}\n{$errorFile}\n{$errorLine}\n\n";

            // ファイルを開く
            $fileHandle = fopen($logFilePath, 'a');
            if ($fileHandle === false) {
                // ファイルを開けなかった時のエラー処理
                // echo "Failed to open log file for writing.";
                // exit;
            } else {
                // ファイルに書き込む
                fwrite($fileHandle, $logContent);

                // ファイルを閉じる
                fclose($fileHandle);
            }

            return Log::info("Error getScrapingData" . Carbon::now() . $logFilePath);

            if (!$isBeacon) {
                $message = "{$this->indent} [ERROR] - Request failed at [GET] {$url}";
                sendMessageViaChatworkScrapingReport($publisherName, $message);
            }
        }
    }

    private function removeOctoparseData($taskId)
    {
        $headers = [
            'Content-Type' => 'application/json,text/json',
            'Authorization' => 'bearer ' . $this->accessToken,
        ];

        $url = self::URL_DELETE_DATA . '?taskId=' . $taskId;
        try {
            $response = $this->requestAPI($url, self::POST, $headers);
            // if response get "unauthorized", refresh token
            if ($this->isTokenExpired == true) {
                $messageUnauthorize = "Unauthorized to delete data" . PHP_EOL . "Refreshing Access Token...";
                sendMessageViaChatworkScrapingReport($this->propData->publisher->name, $messageUnauthorize);
                $tryRefreshToken = $this->octoparseRefreshToken();

                // assign new access_token and refresh_token
                $this->accessToken = $tryRefreshToken->access_token;
                $this->refreshToken = $tryRefreshToken->refresh_token;
                Log::info("REFRESH TOKEN" . json_encode($tryRefreshToken, JSON_PRETTY_PRINT));

                // try remove octoparse data again
                $messageTryRemoveData = "Try to remove data again after refreshing access token";
                sendMessageViaChatworkScrapingReport($this->propData->publisher->name, $messageTryRemoveData);

                // make sure headers is updated with new access_token
                $headers = [
                    'Content-Type' => 'application/json,text/json',
                    'Authorization' => 'bearer ' . $this->accessToken,
                ];

                $this->requestAPI($url, self::POST, $headers);
            }
        } catch (\Exception $e) {
            return Log::info("Error removeOctoparseData" . Carbon::now() . print_r($e, true));

            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            sendMessageOfErrorReport("ScrapingCommand (removeOctoparseData Function),", $e);
            //------------------------------------------------------
        }
    }

    // The API request handler
    private function requestAPI($url, $method, $headers, $body = null)
    {
        try {
            $response = $this->client->request($method, $url, [
                'headers' => $headers,
                'form_params' => $body,
            ]);
            if ($response->getStatusCode() == 200) {
                $this->isTokenExpired = false;
            }
            //dd($this->client);
        } catch (\Exception $e) {
            Log::info("Error requestAPI" . Carbon::now() . print_r($e->getMessage(), true));
            if ($e->getCode() == 401) {
                // set token expired to true
                $this->isTokenExpired = true;
            }
            // if conditional getCode == 401 not working, try this
            if ($e instanceof \GuzzleHttp\Exception\ClientException) {
                $response = $e->getResponse();
                $responseBodyAsString = $response->getBody()->getContents();
                $responseBodyAsObject = json_decode($responseBodyAsString);
                if ($responseBodyAsObject->error == "unauthorized") {
                    $this->isTokenExpired = true;
                }
            }

            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            sendMessageOfErrorReport("ScrapingCommand (requestAPI Function), Access token : " . $this->accessToken, $e);
            //------------------------------------------------------

            throw new \Exception($e);
        }

        $response_body = (string) $response->getBody();
        $response_body = json_decode($response_body);
        return $response_body;
    }

    // Simulate the API request
    private function simulateRequest($group, $task, $isBeacon = false)
    {

        // The last request
        $lastRequest = $this->lastSimulatedRequest;

        // If this is not a beacon request
        if (!$isBeacon) {

            // Find out if we are still in the same group and task
            $isSameGroup = $lastRequest->group === $group;
            $isSameTask = $lastRequest->task === $task;

            // If this request group and task are not the same as the last one
            // Reset the counter
            if (!($isSameGroup && $isSameTask)) {
                $lastRequest->counter = 0;
            }

            // Update the request history
            $lastRequest->group = $group;
            $lastRequest->task = $task;
            $lastRequest->counter++;
        }

        // ------------------------------------------------

        // Initiate the scraping storage disk
        $storage = Storage::disk('scraping');
        $baseDirectory = env('SCRAPING_SIMULATE_STORAGE_DIRECTORY') ?? 'example';

        // Group/publisher and task folders
        $groupDirectory = "{$baseDirectory}/{$group}";
        $taskDirectory = "{$groupDirectory}/{$task}";

        // Find out if above folders exist
        $groupExists = $storage->exists($groupDirectory);
        $taskExists = $storage->exists($taskDirectory);

        // When they do
        if ($groupExists && $taskExists) {

            // Get all files within the folder
            // And sort them by the filename
            $files = collect($storage->files($taskDirectory))->sort();

            // The request counter
            $requestCounter = $lastRequest->counter ?? 1;
            if ($isBeacon) $requestCounter = 1;

            // Get the file based on the request counter
            // First request will be served the first file from the list, and goes on
            $filePath = $files->get($requestCounter - 1);
            if ($filePath) {

                // Read the file content
                $fileContent = $storage->get($filePath);
                if ($fileContent) return json_decode($fileContent);
            }
        }

        // When nothing found, return an empty result
        return json_decode($storage->get("{$baseDirectory}/empty.json"));
    }

    // Scraping: Finish Status
    private function scrapingFinishStatus()
    {
        try {
            sendChatworkNewLine();
            sendMessageViaChatwork('Start assign properties FINISH_PUBLISH status if all urls are invalid');
            Log::info("Start assign properties FINISH_PUBLISH status if all urls are invalid");

            $query = Property::select(['properties.id', 'property_publish.properties_id'])->where([
                ['property_statuses_id', '!=', PropertyStatus::FINISH_PUBLISH],
                ['property_statuses_id', '!=', PropertyStatus::NOT_POSTED]
            ])->join('property_publish', 'property_publish.properties_id', '=', 'properties.id');
            $query->addSelect(DB::raw('`property_publish`.`publication_destination`'));
            $query->addSelect(DB::raw('`property_publish`.`is_link_invalid`'));
            $query->addSelect(DB::raw("GROUP_CONCAT(`property_publish`.`publication_destination` SEPARATOR ',') AS `group_publication_destination`"));

            $invalidLink = '';
            $invalidLink .= "CASE ";
            $invalidLink .= "WHEN INSTR(GROUP_CONCAT(`property_publish`.`is_link_invalid` SEPARATOR ','), '0') THEN 0 ";
            $invalidLink .= "ELSE 1 ";
            $invalidLink .= "END as is_invalid_true";
            $query->selectRaw($invalidLink);

            $query->havingRaw("INSTR(`group_publication_destination`, 'atHome') OR INSTR(`group_publication_destination`, 'SUMMO')");

            $query->groupBy('property_publish.properties_id');

            $properties = $query->get();

            $propertiesID = [];
            if (!empty($properties)) {
                foreach ($properties as $key => $property) {
                    if ($property->is_invalid_true == '1') {
                        $propertiesID[] = $property->properties_id;
                        print "propertyIDs: " . json_encode($property->properties_id) . "\n";
                    }
                }
            } else {
                sendMessageViaChatwork('Property not found: ' . json_encode($properties));
                Log::info("Property not found " . json_encode($properties));
            }

            if (!empty($propertiesID)) {
                $finishedProperties = Property::whereIn('id', $propertiesID)->update([
                    'property_statuses_id' => PropertyStatus::FINISH_PUBLISH
                ]);
                if ($finishedProperties) {
                    sendMessageViaChatwork('propertyIDs: ' . json_encode($propertiesID));
                    Log::info("propertyIDs: " . json_encode($propertiesID));
                    sendMessageViaChatwork('Success update property status');
                    Log::info("Success update property status ");
                }
            } else {
                Log::info("Property not found: " . json_encode($properties));
                sendMessageViaChatwork('Property not found: ' . json_encode($properties));
            }
        } catch (\Exception $th) {
            Log::info("Error scrapingFinishStatus: " . $th->getMessage());
            sendMessageOfErrorReport("Error scrapingFinishStatus: " . $th->getMessage());
            throw $th;
        }
    }
}
