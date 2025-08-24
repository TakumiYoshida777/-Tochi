<div class="col-12 col-lg-6">
    <div class="content-inquiry">
        <h2 class="title">お問い合わせ</h2>
        <?php
            $today = date("Y/m/d H:i:s");
	        $start_day = "2023/12/25 00:00:00";
	        $target_day = "2024/01/05 00:00:00";
            if (strtotime($start_day) <= strtotime($today) && strtotime($today) < strtotime($target_day)) :
        ?>
        <p style="margin-bottom:1rem;">※年末年始のお問い合わせは1月5日(金)以降のご返答となる場合があります</p>
        <?php endif; ?>
        <form class="form" data-parsley>

            <!-- Inquiry category - Start -->
            @relativeInclude('controls.category')
            <!-- Inquiry category - End -->

            @if( $isGuest )

                <!-- Customer name - Start -->
                <div class="form-group mb-2">
                    <input type="name" v-model="inquiry.name" class="form-control form-control-property"
                        placeholder="お名前" required data-parsley-required-message="お名前が必要です">
                </div>
                <!-- Customer name - End -->

                <!-- Customer email - Start -->
                <div class="form-group mb-2">
                    <input type="email" v-model="inquiry.email" v-model="customer_email" class="form-control form-control-property"
                        placeholder="メールアドレスを入力してください" required data-parsley-required-message="メールが必要です">
                </div>
                <!-- Customer email - End -->

            @endif

            <!-- Phone number - Start -->
            @relativeInclude('controls.phone')
            <!-- Phone number - End -->

            <!-- Referrer - Start -->
            @relativeInclude('controls.referrer')
            <!-- Referrer - End -->

            {{-- Show only catergory "店舗で詳細を聞きたい" checked --}}
            <div v-if="inquiry.category === 'recommendation'">
                <div v-if="!isGuestActive">
                    <div v-if="currentCustomer.housemaker_id === null && currentCustomer.company_users_id === null">
                        <!-- Shop - Start -->
                        @relativeInclude('controls.shop')
                        <!-- Shop - End -->
                    </div>
                </div>
                <div v-else>
                    <!-- Shop - Start -->
                    @relativeInclude('controls.shop')
                    <!-- Shop - End -->
                </div>

                <!-- Booking input - Start -->
                @relativeInclude('controls.booking')
                <!-- Booking input - End -->

                <!-- Visitors - Start -->
                @relativeInclude('controls.visitor')
                <!-- Visitors - End -->
            </div>

            <!-- Inquiry content - Start -->
            @php
                $contentPlaceholder = $isGuest ? 'お問い合わせ内容をご記入ください' : 'ここに当物件へのお問い合わせ内容をご記載ください。';
            @endphp
            <textarea name="content" v-model="inquiry.content" class="form-control form-control-property" placeholder="{{ $contentPlaceholder }}"
                required data-parsley-required-message="お問い合わせ内容を入力してください。">
            </textarea>
            <!-- Inquiry content - End -->

            <!-- The property information - Start -->
            <textarea name="detail" v-model="inquiry.detail" class="form-control form-control-property" style="display:none" required></textarea>
            <p v-html="inquiry.detail"></p>
            <!-- The property information - End -->

            <!-- Submit button - Start -->
            <div class="row">
                <div class="col-6 col-lg-8 mx-auto mt-4 px-0">
                    <button-action v-model="isLoading" type="submit" label="送信する" :disabled="isLoading"></button-action>
                </div>
            </div>
            <!-- Submit button - End -->

        </form>
    </div>
</div>
