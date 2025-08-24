<div class="form-group mb-2">
    <label class="text-muted">来店予定人数</label>
    <div class="row mx-n1">
        <div class="col-12">
            <div class="row">
                <label style="text-align:right;" class="col-md-2 pt-3">大人</label>
                <input type="number" min="0" name="adult-visitor" v-model.number="inquiry.adultVisitor"
                class="form-control form-control-property col-md-4" placeholder="1">
                <label class="col-md-6 pt-3">人</label>
            </div>
        </div>
        <div class="col-12">
            <div class="row">
                <label style="text-align:right;" class="col-md-2 pt-3">子供</label>
                <input type="number" min="0" name="child-visitor" v-model.number="inquiry.childVisitor"
                class="form-control form-control-property col-md-4" placeholder="1">
                <label class="col-md-6 pt-3">人</label>
            </div>
        </div>
    </div>
</div>
