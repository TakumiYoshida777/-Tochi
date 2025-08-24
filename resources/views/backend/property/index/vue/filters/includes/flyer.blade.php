<div class="row mt-2">
    <div class="col-3 d-flex align-items-center">@lang('label.flyer')</div>
    <div class="col-9">
        <div class="row mx-n2">
            <div class="px-2 col-auto">

                <div class="icheck-cyan" v-for="name in [ 'flyer-true' ]">
                    <input type="checkbox" v-model="filterFlyerTrue" :id="name" :name="name" :disabled="!filterFlyerFalse"
                        :true-value="true" :false-value="false" />
                    <label :for="name">@lang('label.yes')</label>
                </div>

            </div>
            <div class="px-2 col-auto">

                <div class="icheck-cyan" v-for="name in [ 'flyer-false' ]">
                    <input type="checkbox" v-model="filterFlyerFalse" :id="name" :name="name" :disabled="!filterFlyerTrue"
                        :true-value="true" :false-value="false" />
                    <label :for="name">@lang('label.none')</label>
                </div>

            </div>
        </div>
    </div>
</div>
