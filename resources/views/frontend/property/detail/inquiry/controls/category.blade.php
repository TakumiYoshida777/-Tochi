
<!-- Inquiry category - Start -->
<div class="form-group mb-3">
    <label class="radiomark radiomark-sm">
        <input type="radio" name="category" v-model="inquiry.category" value="recommendation" checked>
        <span class="radiomark-label">店舗で詳細を聞きたい</span>
    </label>
</div>

<div class="form-group mb-3">
    <label class="radiomark radiomark-sm">
        <input type="radio" name="category" v-model="inquiry.category" value="detail" checked>
        <span class="radiomark-label">
            <span class="d-block">メールで詳細を知りたい</span>
        </span>
    </label>
</div>

<div class="form-group mb-3">
    <label class="radiomark radiomark-sm">
        <input type="radio" name="category" v-model="inquiry.category" value="other" checked>
        <span class="radiomark-label">その他</span>
    </label>
</div>
<!-- Inquiry category - End -->
