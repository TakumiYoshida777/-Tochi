<?php

namespace App\Console\Commands;

use App\Mail\TestCustomerNewsMail;
use Carbon\Carbon;
use SendGrid\Mail\To;

use GuzzleHttp\Client;
use SendGrid\Mail\From;
use SendGrid\Mail\Mail;
use App\Models\Customer;
use SendGrid\Mail\SendAt;
use Illuminate\Support\Str;
use App\Models\PropertyType;
use Illuminate\Http\Request;
use App\Models\PropertyStatus;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Models\CustomerNewsProperty;
use App\Models\CustomerPropertyType;
use App\Models\CustomerNew as CustomerNews;
use Illuminate\Support\Facades\Mail as FacadesMail;

class SendCustomerNewsEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:sendCustomerNewsEmail {options=null} {--isDisableSendingEmail}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    private function logInfo($output)
    {
        \Log::info($output);
        $this->info($output);
    }

    const EMPTY_LABEL = 'なし';
    const RANGE_SEPARATOR = '~';
    const NEWLINE = '<br>';


    /**
     * Execute the console command.
     *
     * Send emails not sent yet.
     *
     * @return mixed
     */
    public function handle()
    {
        //TEMPORARY CANCELLING OF CUSTOMER NEWS DUE TO INCORRECT PROPERTY STATUSES
        // return;

        //------------------------------------------------------
        //Use try Catch for sending Email
        //------------------------------------------------------
        try {
            $this->logInfo('Execute email:sendCustomerNewsEmail');

            $testTargetEmail = null;

            // The command options
            $options = $this->argument('options');

            // Calling the command as "email:sendCustomerNewsEmail --isDisableSendingEmail"
            // will disable the sending process
            $shouldSendEmail = !$this->option('isDisableSendingEmail');

            if ($options) {
                $contains = Str::contains($options, 'testTargetEmail');
                // -----------------------------------------------------------
                // Condition 2 If the command will be called as "email:sendCustomerNewsEmail testTargetEmail=****@***.*** ",
                // -----------------------------------------------------------
                if ($contains) {
                    $optionEmail = explode('=', $options);
                    $testTargetEmail = $optionEmail[1];
                    $shouldSendEmail = false;
                }
            }

            $customerNewsList = CustomerNews::with(['customer', 'customer_news_property.property'])
                ->where(function ($query) {
                    // check customer_news.type
                    $query->where('type', CustomerNews::ADD_PROPERTY)
                        ->orWhere('type', CustomerNews::PROPERTY_UPDATE)
                        ->orWhere('type', CustomerNews::PROPERTY_END);
                })
                ->where('is_send_email', 0) // only email not sent yet.
                ->get();

            // Get all customer ID from the customer news
            $customerIDs = collect();
            foreach ($customerNewsList as $customerNews) {
                $customerIDs->push($customerNews->customers_id);
            }
            $customerIDs = $customerIDs->unique();

            // Get all customers
            $customerQuery = Customer::with('customer_news.customer_news_property.property')
                ->whereIn('id', $customerIDs->all());

            // [option] If set testTargetEmail, restrict it.
            if ($testTargetEmail) {
                $customerQuery->where('email', $testTargetEmail);
            }
            $customers = $customerQuery->get();

            // Log report ------------------------------------------------------------
            $this->logInfo(sprintf("%d customerNews , %d customers", count($customerNewsList), count($customerNewsList)));
            $this->logInfo("Should Send Email " . $shouldSendEmail);
            // Execute to send email for each customer.
            foreach ($customers as $customer) {
                // temporary ignoring due to customer's request until implement on/off feature for sending email.
                if ($customer->email == 'b.b121618@gmail.com') {
                    continue;
                }
                $this->createAndSendEmailToCustomer(
                    $customer,
                    $shouldSendEmail
                );
            }
            // send message report
            $roomIdKaibi = config('scraping.grune_kaibi_chat');
            $dateReport = Carbon::now()->format('Y年 m月 d日');
            $messageContent = '[自動通知] ' . $dateReport . '分の物件お知らせメールが一斉送信されました。';
            sendMessageViaChatworkCustomID($roomIdKaibi, $messageContent);
        } catch (\Exception $e) {
            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            sendMessageOfErrorReport(
                "Failed Send Emails Record",
                $e
            );
            //------------------------------------------------------
        }
        $this->logInfo('Finish email:sendCustomerNewsEmail');
    }

    // -----------------------------------------------------------
    //  Sending email process of one company
    // -----------------------------------------------------------
    private function createAndSendEmailToCustomer($customer, $shouldSendEmail)
    {
        $isSucceedInformingProcess = false;
        $to_email       = $customer->email;

        $htmlContent = $this->composeEmailContent($customer);
        $this->logInfo($htmlContent);
        // prepare email
        $from = new From('info@tochi-s.net', 'トチサーチ');
        $subject = "【トチサーチ】物件情報のお知らせ";
        $recipient = new To($to_email, $customer->name);
        $time = new SendAt(Carbon::now()->addMinutes(5)->timestamp);

        $email = new Mail();
        $email->setFrom($from);
        $email->setSubject($subject);
        $email->addTo($recipient);
        $email->addContent("text/html", $htmlContent);
        //$email->setSendAt($time);

        //------------------------------------------------------
        //ADD BCC EMAILS
        //------------------------------------------------------
        $bccEmails = [
            "saito@siik.co.jp" => "Grune Staff" //user email and name
        ];
        $email->addBccs($bccEmails);
        //------------------------------------------------------

        // send email if $shouldSendEmail == true AND $htmlContent is Not Null
        // only sent to customer where customer.is_customer_news_enabled = 1
        if ($shouldSendEmail && !empty($htmlContent) && $customer->is_customer_news_enabled == Customer::ENABLE_EMAIL_NEWS) {
            $this->logInfo(Carbon::now() . " - SendEmail");
            //------------------------------------------------------
            //Use try Catch for sending Email
            //------------------------------------------------------
            // send email
            //------------------------------------------------------
            $sendgrid = new \SendGrid(config('mail.SENDGRID_API_KEY'));
            $top30content = Str::limit(strip_tags(trim($htmlContent)), 30, $end = '...');
            try {
                $isSucceedInformingProcess = true;
                $sendgrid->send($email);
                // FacadesMail::to($to_email)->send(new TestCustomerNewsMail($htmlContent));
                //------------------------------------------------------
                // SAVE LOG INFO
                //------------------------------------------------------
                $this->logInfo(Carbon::now() . " - Send Emails Record: ", ['to' => $to_email, 'cc' => '', 'from' => $from, 'content' => $top30content]);
                //------------------------------------------------------
            } catch (\Exception $e) {
                $this->logInfo(Carbon::now() . " - Failed Send Emails Record: ", ['to' => $to_email, 'cc' => '', 'from' => $from, 'content' => $top30content, 'error' => $e->getMessage()]);
                sendMessageOfErrorReport(
                    "email content: " . $top30content
                );
            }
            //------------------------------------------------------
        } else {
            //------------------------------------------------------
            //Condition 1 send email Content to chatwork and dont send email
            //------------------------------------------------------
            $isSucceedInformingProcess = true;
            sendMessageOfErrorReport(
                "email content: - isDisableSendingEmail Command, not sending email but send email content to chatwork"
            );
        }


        if ($isSucceedInformingProcess) {
            // update customer news is send email to true after complete send email
            foreach ($customer->customer_news as $customerNews) {
                if (!$customerNews->is_send_email) {
                    $this->logInfo('Update customer_news.is_send_email=1 id:' . ($customerNews->id));
                    $customerNews->is_send_email = 1;
                    $customerNews->save();
                }
            }
        }
    }

    // -----------------------------------------------------------
    //  Prepare Email Content
    //  Input: customer model
    //  Output: one string(html contents)
    // -----------------------------------------------------------
    private function composeEmailContent($customer)
    {
        $isContainerEmpty = true;
        // Prepare the properties container
        $container = (object) [
            'land' => (object) [
                'new' => collect(),
                'updated' => collect(),
                'deleted' => collect(),
            ],
            'newHouse' => (object) [
                'new' => collect(),
                'updated' => collect(),
                'deleted' => collect(),
            ],
            'oldHouse' => (object) [
                'new' => collect(),
                'updated' => collect(),
                'deleted' => collect(),
            ],
        ];

        // Get customer's property-type selection
        $customerPropertyTypeIDs = CustomerPropertyType::where('customers_id', $customer->id)
            ->where('is_enabled', true)->get()
            ->pluck('property_types_id');

        // Loop and process the customer news
        $arrIdsProperty = []; // array of unique property id
        foreach ($customer->customer_news as $customerNews) {

            // The news type
            $newsType = $customerNews->type;

            // Find out if the news is draft and has property news
            $isDraft = !$customerNews->is_send_email;
            $hasPropertyNews = !empty($customerNews->customer_news_property);

            if ($isDraft && $hasPropertyNews) {
                foreach ($customerNews->customer_news_property as $propertyNews) {

                    // Skip if the property doesn't exist
                    if (empty($propertyNews->property)) continue;

                    // The property model
                    $property = $propertyNews->property;
                    $propertyType = $property->property_types_id;

                    // Skip if property-type is undefined
                    // OR customer does not select this property type
                    if (!$propertyType || !$customerPropertyTypeIDs->contains($propertyType)) continue;

                    //// Start composing the property meta ////
                    //// compose unique property id, (no duplicate) ////
                    if (!in_array($property->id, $arrIdsProperty)) {
                        // Push the property
                        $propertyMeta = collect();
                        $propertyMeta->push("住所: {$property->location}");

                        // Compose the price string
                        $priceRange = $this->getPriceRange($property);
                        $priceRange = $priceRange->join(self::RANGE_SEPARATOR);
                        $propertyMeta->push("価格: {$priceRange}");

                        // Compose the land area string
                        $areaRange = $this->getAreaRange($property);
                        $areaRange = $areaRange->join(self::RANGE_SEPARATOR);
                        $propertyMeta->push("土地面積: {$areaRange}");

                        // Compose the page URL
                        $isRemovalType = $newsType === CustomerNews::PROPERTY_END;
                        if (!$isRemovalType && !empty($property->url->frontend_view)) {
                            $url = $this->composeURLMarkup($property->url->frontend_view);
                            $propertyMeta->push("URL: {$url}");
                        }

                        // Join all the property meta, wrap it in <p> tag
                        $joinedMeta = $propertyMeta->join(self::NEWLINE);
                        $stringMeta = "<p>{$joinedMeta}</p>";

                        // Get the container group
                        $propertyGroup = $this->getPropertyGroup($propertyType);
                        $newsGroup = $this->getNewsGroup($newsType);

                        // Skip if property_status_id is FINISH_PUBLISH when customer news type is 'new' or 'updated'
                        if ($newsGroup == 'new' || $newsGroup == 'updated') {
                            if ($property->property_status_id == PropertyStatus::FINISH_PUBLISH) continue;
                        }

                        // Push to the container
                        // dd( $container->{$propertyGroup}->{$newsGroup} );
                        $groupContainer = $container->{$propertyGroup}->{$newsGroup};
                        $groupContainer->push($stringMeta);
                        $isContainerEmpty =  false;

                        array_push($arrIdsProperty, $propertyNews->property_id);
                    }
                }
            }
        }
        if ($isContainerEmpty) {
            return null;
        } else {
            // Compose the email body and return it
            return $this->composeEmailBody($customer, $container);
        }
    }

    private function composeEmailBody($customer, $container)
    {
        $title = [
            'land' => '■土地',
            'newHouse' => '■新築建売',
            'oldHouse' => '■中古住宅',
            'new' => '■新規登録物件',
            'updated' => '■更新があった物件',
            'deleted' => '■削除された物件'
        ];

        //// Append the intro ////
        $introHtml = '' .
            "<h2>■■更新があった物件情報をお知らせいたします■■</h2>
            <p>（本メールは物件情報をお客様にお送りしている自動返信メールです。返信はできません。）</p>
            <p>{$customer->name} 様</p>
            <p>
                お世話になっております。トチサーチ運営事務局でございます。<br>
                お客様の希望エリア内で情報の更新があった物件情報を送信させていただいております。
            </p>
            <br>";


        //// Compose the properties meta content ////
        $bodyHtml = collect()->push('<div>'); // Start the container
        foreach ($container as $propertyType => $propertyGroup) {

            // Push the property type title
            if ($title[$propertyType]) $bodyHtml->push("<p>{$title[$propertyType]}</p>");

            // Start the container
            $bodyHtml->push('<div style="margin-left:14px">');
            foreach ($propertyGroup as $newsType => $newsGroup) {

                // Push the news type title
                if ($title[$newsType]) $bodyHtml->push("<p>{$title[$newsType]}</p>");

                // Start the container
                $bodyHtml->push('<div style="margin-left:14px">');

                // Push an empty label when empty
                if ($newsGroup->isEmpty()) $bodyHtml->push(self::EMPTY_LABEL);

                // Otherwise, push and join the properties
                else foreach ($newsGroup as $property) {
                    $bodyHtml->push($property);
                }

                $bodyHtml->push('</div>'); // End the container
            }
            $bodyHtml->push('</div>'); // End the container
        }
        $bodyHtml->push('</div>'); // End the container
        $bodyHtml = $bodyHtml->join('');

        //// Append the outro ////
        $outroHtml = '' .
            "<p>
                ※なお万が一身に覚えのない場合は、お手数ですが運営事務局までご連絡をお願いたします。<br>
                →お問い合わせ <br>
                info@tochi-s.net
            </p>
            <p>
                ——————————————————————— <br>
                サイトURL：<a href='https://tochi-s.net'>https://tochi-s.net</a>
            </p>
            <p>
                【会社情報】<br>
                株式会社Beyond ets <br>
                〒984-0001 宮城県仙台市若林区鶴代町3-15 <br>
                TEL:050-3615-1795 <br>
                営業時間：平日 9時～18時 <br>
                ———————————————————————
            </p>";

        return "{$introHtml} {$bodyHtml} {$outroHtml}";
    }

    // Compose the land area string
    private function composeAreaString($landArea)
    {
        $areaTsubo = toTsubo($landArea, '0,0');
        return "{$areaTsubo}坪({$landArea}㎡)";
    }

    // Compose the property URL markup
    private function composeURLMarkup($url)
    {
        return "<a href=\"{$url}\">{$url}</a>";
    }

    // Get the price range (min and max pair)
    private function getPriceRange($property)
    {
        $priceRange = collect();

        // When minimu price is empty, push just an empty label
        if (empty($property->minimum_price)) $priceRange->push(self::EMPTY_LABEL);

        // Otherwise
        else {

            // Min price
            $priceRange->push(toManDisplay($property->minimum_price));

            // Max price
            $maxPrice = $property->maximum_price;
            if ($maxPrice) $priceRange->push(toManDisplay($maxPrice));
        }

        // Return the price range
        return $priceRange;
    }

    // Get the land-area range (min and max pair)
    private function getAreaRange($property)
    {
        $areaRange = collect();

        // If minimum land area is empty, push an empty label
        if (empty($property->minimum_land_area)) $areaRange->push(self::EMPTY_LABEL);

        // Otherwise
        else {

            // Compose and push the min land area
            $areaRange->push($this->composeAreaString($property->minimum_land_area));

            // Compose and push the max land area
            $maxArea = $property->maximum_land_area;
            if ($maxArea) $areaRange->push($this->composeAreaString($maxArea));
        }

        // Return the area range
        return $areaRange;
    }

    // Get the container property group
    private function getPropertyGroup($propertyType)
    {
        switch ($propertyType) {
            case PropertyType::JUST_LAND:
                return 'land';
            case PropertyType::NEW_HOUSE:
                return 'newHouse';
            case PropertyType::SECOND_HAND_HOUSE:
                return 'oldHouse';
        }
    }

    // Get the container news group
    private function getNewsGroup($newsType)
    {
        switch ($newsType) {
            case CustomerNews::ADD_PROPERTY:
                return 'new';
            case CustomerNews::PROPERTY_UPDATE:
                return 'updated';
            case CustomerNews::PROPERTY_END:
                return 'deleted';
        }
    }

    private static function createEmailContents($customer)
    {
        // Get customer's property-type selection
        $customerPropertyTypeIDs = CustomerPropertyType::where('customers_id', $customer->id)
            ->where('is_enabled', true)->get()->pluck('property_types_id');

        // generate list of new registered property (CustomerNews::ADD_PROPERTY)
        $newRegisteredProperty = '';
        foreach ($customer->customer_news as $customerNews) {

            $isDraft = !$customerNews->is_send_email;
            $isRegistrationNews = $customerNews->type == CustomerNews::ADD_PROPERTY;
            $hasPropertyNews = !empty($customerNews->customer_news_property);

            if ($isDraft && $isRegistrationNews && $hasPropertyNews) {
                foreach ($customerNews->customer_news_property as $propertyNews) {

                    // Skip if the property doesn't exist
                    if (empty($propertyNews->property)) continue;

                    // The property model
                    $property = $propertyNews->property;
                    $propertyTypeID = $property->property_types_id;

                    // Skip if property-type is undefined
                    // OR customer does not select this property type
                    if (!$propertyTypeID || !$customerPropertyTypeIDs->has($propertyTypeID)) continue;

                    // Min price
                    $minPrice = toManDisplay($property->minimum_price);

                    // Max price
                    $maxPrice = $property->maximum_price;
                    $maxPrice = $maxPrice == null ? '' : ' ~ ' . toManDisplay($maxPrice);

                    // Min area
                    $minArea = $property->minimum_land_area;
                    $minArea = toTsubo($minArea, '0,0') . '坪(' . $minArea . '㎡)';

                    // Max area
                    $maxArea = $property->maximum_land_area;
                    $maxArea = $maxArea == null ? '' : ' ~ ' . toTsubo($maxArea, '0,0') . '坪(' . $maxArea . '㎡)';

                    $newRegisteredProperty .= '
                        <p>
                            住所 : ' . $property->location . '<br>
                            価格 : ' . $minPrice . $maxPrice . '<br>
                            土地面積 : ' . $minArea . $maxArea . ' <br>
                            URL : <a href="' . $property->url->frontend_view . '">' . $property->url->frontend_view . '</a>
                        </p>
                    ';
                }
            }
        }

        // generate list of updated property (CustomerNews::PROPERTY_UPDATE)
        $updatedProperty = '';
        foreach ($customer->customer_news as $customerNews) {

            $isDraft = !$customerNews->is_send_email;
            $isUpdateNews = $customerNews->type == CustomerNews::PROPERTY_UPDATE;
            $hasPropertyNews = !empty($customerNews->customer_news_property);

            if ($isDraft && $isUpdateNews && $hasPropertyNews) {
                foreach ($customerNews->customer_news_property as $propertyNews) {

                    // Skip if the property doesn't exist
                    if (empty($propertyNews->property)) continue;

                    // The property model
                    $property = $propertyNews->property;
                    $propertyTypeID = $property->property_types_id;

                    // Skip if property-type is undefined
                    // OR customer does not select this property type
                    if (!$propertyTypeID || !$customerPropertyTypeIDs->has($propertyTypeID)) continue;

                    // Min price
                    $minPrice = toManDisplay($property->minimum_price);

                    // Max price
                    $maxPrice = $property->maximum_price;
                    $maxPrice = $maxPrice == null ? '' : ' ~ ' . toManDisplay($maxPrice);

                    // Min land area
                    $minArea = $property->minimum_land_area;
                    $minArea = toTsubo($minArea, '0,0') . '坪(' . $minArea . '㎡)';

                    // Max land area
                    $maxArea = $property->maximum_land_area;
                    $maxArea = $maxArea == null ? '' : ' ~ ' . toTsubo($maxArea, '0,0') . '坪(' . $maxArea . '㎡)';

                    $updatedProperty .= '
                        <p>
                            住所 : ' . $property->location . '<br>
                            価格 : ' . $minPrice . $maxPrice . '<br>
                            土地面積 : ' . $minArea . $maxArea . ' <br>
                            URL : <a href="' . $property->url->frontend_view . '">' . $property->url->frontend_view . '</a>
                        </p>
                    ';
                }
            }
        }

        // generate list of deleted property(CustomerNews::PROPERTY_END)
        $deletedProperty = '';
        foreach ($customer->customer_news as $customerNews) {

            $isDraft = !$customerNews->is_send_email;
            $isRemovalNews = $customerNews->type == CustomerNews::PROPERTY_END;
            $hasPropertyNews = !empty($customerNews->customer_news_property);

            if ($isDraft && $isRemovalNews && $hasPropertyNews) {
                foreach ($customerNews->customer_news_property as $propertyNews) {

                    // Skip if the property doesn't exist
                    if (empty($propertyNews->property)) continue;

                    // The property model
                    $property = $propertyNews->property;
                    $propertyTypeID = $property->property_types_id;

                    // Skip if property-type is undefined
                    // OR customer does not select this property type
                    if (!$propertyTypeID || !$customerPropertyTypeIDs->has($propertyTypeID)) continue;

                    // Min price
                    $minPrice = toManDisplay($property->minimum_price);

                    // Max price
                    $maxPrice = $property->maximum_price;
                    $maxPrice = $maxPrice == null ? '' : ' ~ ' . toManDisplay($maxPrice);

                    // Min land area
                    $minArea = $property->minimum_land_area;
                    $minArea = toTsubo($minArea, '0,0') . '坪(' . $minArea . '㎡)';

                    // Max land area
                    $maxArea = $property->maximum_land_area;
                    $maxArea = $maxArea == null ? '' : ' ~ ' . toTsubo($maxArea, '0,0') . '坪(' . $maxArea . '㎡)';

                    $deletedProperty .= '
                        <p>
                            住所 : ' . $property->location . '<br>
                            価格 : ' . $minPrice . $maxPrice . '<br>
                            土地面積 : ' . $minArea . $maxArea . ' <br>
                        </p>
                    ';
                }
            }
        }

        if ($newRegisteredProperty == '') {
            $newRegisteredProperty = "なし";
        }

        if ($updatedProperty == '') {
            $updatedProperty = "なし";
        }

        if ($deletedProperty == '') {
            $deletedProperty = "なし";
        }

        $htmlContent = "
            <h2>■■更新があった物件情報をお知らせいたします■■</h2>
            <p>（本メールは物件情報をお客様にお送りしている自動返信メールです。返信はできません。）</p>
            <p>$customer->name 様</p>
            <p>
                お世話になっております。トチサーチ運営事務局でございます。<br>
                お客様の希望エリア内で情報の更新があった物件情報を送信させていただいております。
            </p>
            <br>
            <p>■新規登録物件</p>
            $newRegisteredProperty
            <p>■更新があった物件</p>
            $updatedProperty
            <p>■削除された物件</p>
            $deletedProperty
            <br>
            <p>
            ※なお万が一身に覚えのない場合は、お手数ですが運営事務局までご連絡をお願いたします。<br>
            →お問い合わせ <br>
            info@tochi-s.net
        </p>
        <p>
            ——————————————————————— <br>
            サイトURL：<a href='https://tochi-s.net'>https://tochi-s.net</a>
        </p>
        <p>
            【会社情報】<br>
            株式会社Beyond ets <br>
            〒984-0001 宮城県仙台市若林区鶴代町3-15 <br>
            TEL:050-3615-1795 <br>
            営業時間：平日 9時～18時 <br>
            ———————————————————————
        </p>
        ";
        return $htmlContent;
    }
}
