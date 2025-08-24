<script type="text/x-template" id="tablelike-placeholder-item-tpl">
    <div class="tablelike-item border-top border-right mt-3 mt-xl-0 glimmer">
        <div class="row mx-0">

            <!-- Date column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-300px col-xl-150px">
                <placeholder-column></placeholder-column>
            </div>
            <!-- Date column - End -->

            <!-- Company column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg">
                <div class="border-top d-lg-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Company column - End -->

            <!-- Company user column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-200px col-xl-140px">
                <div class="border-top d-lg-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Company user column - End -->

            <!-- Column break - Columns below this will start a new row - Start -->
            <div class="col-12 d-xl-none"></div>
            <!-- Column break - Columns below this will start a new row - End -->

            <!-- User email column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-300px col-xl-220px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- User email column - End -->

            <!-- User role column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- User role column - End -->

            <!-- Column break - Columns below this will start a new row - Start -->
            <div class="col-12 d-xl-none"></div>
            <!-- Column break - Columns below this will start a new row - End -->

            <!-- Activity column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-140px"  style="font-weight:bold;">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Activity column - End -->

            <!-- Detail column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-200px col-xl-160px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Detail column - End -->

        </div>
        <div class="border-bottom d-xl-none"></div>
    </div>
</script>

<script> @minify
    (function( $, io, document, window, undefined ){
        // ----------------------------------------------------------------------
        // Result placeholder
        // ----------------------------------------------------------------------
        Vue.component( 'PlaceholderItem', {
            // ------------------------------------------------------------------
            props: [ 'value', 'index' ],
            template: '#tablelike-placeholder-item-tpl',
            // ------------------------------------------------------------------
            data: function(){ return {}},
            // ------------------------------------------------------------------
        });
        // ----------------------------------------------------------------------
    }( jQuery, _, document, window ));
@endminify </script>

