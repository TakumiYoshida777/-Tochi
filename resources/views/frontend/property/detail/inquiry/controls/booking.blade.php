<div class="form-group mb-2">
    <label class="text-muted">予約希望日時</label>
    <div class="row mx-n1">
        <div class="px-1 col-6">
            <date-picker name="booking-date" v-model="inquiry.bookingDate" type="date" class="w-100" input-class="form-control form-control-property m-0" 
                format="YYYY-MM-DD" value-type="format" placeholder="日付をカレンダーから選択">
            </date-picker>
        </div>
        <div class="px-1 col-6">
            <select name="booking-time" v-model="inquiry.bookingTime" class="form-control form-control-property" 
                placeholder="時間を選択" :disabled="!inquiry.bookingDate">
                <option v-for="option in timepickerOptions" :key="option" :value="option">@{{ option }}</option>
            </select>
        </div>
    </div>
</div>