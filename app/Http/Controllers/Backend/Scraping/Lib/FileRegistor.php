<?php

namespace App\Http\Controllers\Backend\Scraping\Lib;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use stdClass;

/**
 * This class only use scraping file upload screen.
 */
class FileRegistor
{

    const notEnable = 0;
    const fileExists = 1;

    // The dataStore and propData
    private $dataStore = null;
    private $propData = null;
    private $publisher = null;

    /**
     * Check Scraping file exist and contents.
     *
     * Return the following string
     * - 'notEnable'
     * - 'fileExists'
     * - '' : OK! Not uploaded yet, you can upload it!
     */
    public function checkScrapingFile( Request $request, $directoryPath, $uploadHistoryOrm, $headerDef, $dataStore ){
        $response = new \stdClass;

        // Assign the dataStore and propData
        $this->dataStore = $dataStore;
        $this->propData = $dataStore->propData;
        $this->publisher = $this->propData->publisher ?? null;

        $scrapingfile = $request->file('file');
        $filename = $request->file('file')->getClientOriginalName();
        $filepath = 'files/' . $directoryPath . '/' . $filename;

        $fileExists = Storage::exists($filepath);
        $fileNameExists = $uploadHistoryOrm::where('file_name', '=', $filename)->exists();

        // --------------------------------------------------------
        // Start to read contents
        // --------------------------------------------------------
        $lineArray = $this->getRowArrayFromUploadedFile($scrapingfile);

        if (count($lineArray) < 0) {
            return 'Error:noLine';
        }
        if (!$this->checkCsvHeader($lineArray[0], $headerDef)) {
            return  'Error:invalidHeader';
        }

        // Compose the REINS propData
        $dataStore->composeReinsPropData( $scrapingfile );

        $dayOfWeek = $this->getDayOfWeekFromFileName($filename);

        if ($dayOfWeek == null) {
            return  'Error:dayOfWeekIsNotFound';
        }

        if( $fileExists || $fileNameExists ){
            return 'Error:fileExists';
        }

        // regex to check if reins csv must have reins task id ex; [id=10]
        $pattern = '/\[([id=]+[0-9]+)\]/';
        preg_match( $pattern, $filename, $matches );
        if(empty($matches)){
            $message = config('scraping.to_dev_team') . PHP_EOL . "REINS: task ID not Exist : " . $filename;
            sendMessageViaChatwork( $message );
            return 'Error:ReinsTaskIdNotExist';
        }
        // Checking is all OK.
        return "";
    }

    /**
     * store data to database using upload file.
     *
     * @param Request $request
     * @param [type] $uploadHistoryOrm = ORM for each uplad history.
     * @param [type] $dataRegisterClass = This class is register to database using dataRow class.
     * @param [type] $dataRowClass = This class is register to database using dataRow class.
     * @return void
     */
    public function store(Request $request, $directoryPath, $uploadHistoryOrm, $dataRegisterClass ){
        $response = new \stdClass;
        try {

            // Get the dataStore
            $dataStore = $this->dataStore;

            // The publisher and log prefix
            $logPrefix = $dataStore->logPrefix ?? null;
            $publisher = $this->propData->publisher ?? null;

            sendChatworkNewLine();
            sendMessageViaChatwork('Starting CSV scraping import');

            $file = $request->file('file');
            $filename = $request->file('file')->getClientOriginalName();
            $filepath = 'files/' . $directoryPath . '/' . $filename;
            $lineArray = $this->getRowArrayFromUploadedFile($request->file('file'));

            // Store record of uploadHistory of DB.
            $scraping = new $uploadHistoryOrm();
            $scraping->file_name = $filename;
            $scraping->created_at = Carbon::now();
            $store = $scraping->save();

            $indent = '--';
            sendMessageViaChatworkScrapingReport( $logPrefix, "{$indent} Uploading file - {$filename}" );

            // --------------------------------------------------------
            // Start to read contents
            // --------------------------------------------------------
            $dayOfWeek = $this->getDayOfWeekFromFileName($filename);
            if ($store) {
                $path = Storage::put($filepath, file_get_contents($file));
                if ($path) {
                    $response->data = $uploadHistoryOrm::orderBy('created_at', 'DESC')->get();
                }

                // Hold the counter
                $counter = 0;

                $ScrapingDataRegister = new $dataRegisterClass();

                // Log the total data
                $total = count( $lineArray ) - 1; // Minus the header row
                sendMessageViaChatworkScrapingReport( $logPrefix, "{$indent} Found {$total} total rows" );
                $headerCsv = []; // for header row
                foreach( $lineArray as $line ){

                    // Skip the header row
                    if( $counter == 0 ){
                        $headerCsv = $line; // Save the header row
                        $counter++;
                        continue;
                    }

                    // Process the content row
                    if( $counter != 0 ){

                        // Log every 100 fold
                        if( $counter % 100 === 0 ){
                            sendMessageViaChatworkScrapingReport( $logPrefix, "{$indent} Processing {$counter} of {$total} data" );
                        }
                        // ver 5 REINS
                        // initial array for store csv to object
                        // we need class object because we need to match with the header row not by number column
                        $headerToObject = new stdClass();

                        $headerToObject->price = $line[0]; // currently assign price manually, because price always undefined if produce from loop
                        foreach($headerCsv as $key => $head){
                            $headerToObject->{$head} = $line[$key];
                        }
                        // dd($headerCsv);
                        // Convert the current row
                        $dataRow = new $publisher->handler();
                        $result = $dataRow->convertFromScrapingData( $headerToObject );

                        if( !$result ){
                            // sendMessageViaChatworkScrapingReport( $logPrefix, \config('chatwork.message_site_layout_is_changed'));
                            continue;
                        }

                        $ScrapingDataRegister->addData( $dataRow );
                    }
                }

                $result = $ScrapingDataRegister->dataRegister( $dayOfWeek, $dataStore );

                sleep(5); // Sleep for 5 seconds. Chatwork API has the request limit
                sendMessageViaChatworkScrapingReport( $logPrefix, "{$indent} Finished the scraping upload" );

                // send message via chat work.
                if (!$result) {
                    if (!app()->isLocal()) {
                        sendMessageViaChatworkScrapingReport( $logPrefix, \config('chatwork.message_site_dataformat_is_changed'));
                    }
                }
            }
        }

        catch (\Throwable $e) {

            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            sendMessageOfErrorReport("Backend/FileRegistor (store Function), Error: ", $e);
            //------------------------------------------------------

            throw $e;
        }
        return $response;
    }

    private function getRowArrayFromUploadedFile($argFile)
    {
        $file = new \SplFileObject($argFile);
        $file->setFlags(
            \SplFileObject::READ_CSV |
                \SplFileObject::READ_AHEAD |
                \SplFileObject::SKIP_EMPTY |
                \SplFileObject::DROP_NEW_LINE
        );
        $file->setCsvControl(" ");

        $lineArray = [];
        foreach ($file as $line) {
            $lineArray[] = $line;
        }
        return $lineArray;
    }

    private function checkCsvHeader($headerRow, $headerDef)
    {
        if (count($headerRow) != count($headerDef) || count($headerRow) != (count($headerDef) - 4)) {
            //return false;
        }

        for ($i = 0; $i < count($headerDef); $i++) {
            $index = $i;
            if($index>=5 && !isset($headerRow[$index])){
                continue; //Check if ofset on 5/house_layout, 6/housearea, 7/date_built, 8/house_type is empty then continue to nextstep
            }
            $header = $headerRow[$index];
            $def = $headerDef[$index];
            if (strpos($header, $def) >= 0) {
                continue;
            }
            return false;
        }
        return true;
    }

    private $dayOfWeeks = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    private function getDayOfWeekFromFileName($fileName)
    {
        for ($i = 0; $i < count($this->dayOfWeeks); $i++) {
            $result = strpos($fileName, $this->dayOfWeeks[$i]);
            if ($result) {
                return $this->dayOfWeeks[$i];
            }
        }
        return null;
    }
}
