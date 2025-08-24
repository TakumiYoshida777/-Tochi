<div class="row mt-2">
    <div class="col-3 d-flex align-items-center">@lang('label.report_bug')</div>
    <div class="col-9">
        <div class="row mx-n2">
            <div class="px-2 col-auto">

                <div class="icheck-cyan" v-for="name in [ 'reportbug-true' ]">
                    <input type="checkbox" v-model="filterReportBugTrue" :id="name" :name="name" :disabled="!filterReportBugFalse"
                        :true-value="true" :false-value="false" />
                    <label :for="name">@lang('label.yes')</label>
                </div>

            </div>
            <div class="px-2 col-auto">

                <div class="icheck-cyan" v-for="name in [ 'reportbug-false' ]">
                    <input type="checkbox" v-model="filterReportBugFalse" :id="name" :name="name" :disabled="!filterReportBugTrue"
                        :true-value="true" :false-value="false" />
                    <label :for="name">@lang('label.none')</label>
                </div>

            </div>
        </div>
    </div>
</div>
