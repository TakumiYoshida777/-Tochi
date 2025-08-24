
<!-- Inquiry shop - Start -->
<label class="text-muted" for="inquiry-referrer">店舗</label>
<div class="form-group mb-3">
    <label class="radiomark radiomark-sm">
        <input type="radio" class="form-control form-control-property" name="shop" v-model="inquiry.shop" value="shinrifu" checked
        :required="inquiry.category === 'recommendation' ? true : false "
        data-parsley-errors-container="#errorBlock"
        data-parsley-required-message="ご来店頂ける店舗を選択してください。">
        <span class="radiomark-label">建てる窓口 イオンモール新利府南館店</span>
    </label>
</div>

<div class="form-group mb-3">
    <label class="radiomark radiomark-sm">
        <input type="radio" class="form-control form-control-property" name="shop" v-model="inquiry.shop" value="tomiya" checked
        :required="inquiry.category === 'recommendation' ? true : false "
        data-parsley-errors-container="#errorBlock"
        data-parsley-required-message="ご来店頂ける店舗を選択してください。">
        <span class="radiomark-label">
            <span class="d-block">建てる窓口 イオンモール富谷店</span>
        </span>
    </label>
</div>
<div id="errorBlock" class="errorBlock mb-3"></div>
<!-- Inquiry shop - End -->
