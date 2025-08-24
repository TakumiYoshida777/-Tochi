
<div class="form-group mb-2">
    <label class="text-muted" for="inquiry-referrer">トチサーチを知ったきっかけ </label>
    <select name="referrer" v-model="inquiry.referrer" class="form-control form-control-property" id="inquiry-referrer" required>
        {{-- <option value="" disabled selected>トチサーチを知ったきっかけ</option> --}}
        <option value="internet">インターネット検索</option>
        <option value="building">建てる窓口からの紹介</option>
        <option value="friend">友人からの紹介</option>
        <option value="cm">CMを見て</option>
        <option value="housemaker">ハウスメーカーからの紹介</option>
    </select>
</div>

