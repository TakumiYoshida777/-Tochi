<script type="text/x-template" id="tablelike-placeholder-item-tpl">
    <div class="tablelike-item border-top border-right mt-3 mt-xl-0 glimmer">
        <div class="row mx-0">

            <!-- Date column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-130px">
                <placeholder-column></placeholder-column>
            </div>
            <!-- Date column - End -->

            <!-- Property type column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-100px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Property type column - End -->

            <!-- Location column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Location column - End -->

            <!-- Selling price - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-130px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Selling price - End -->

            <!-- Column break - Columns below this will start a new row - Start -->
            <div class="col-12 d-xl-none"></div>
            <!-- Column break - Columns below this will start a new row - End -->

            <!-- Land area column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-250px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Land area column - End -->

            <!-- Column break - Columns below this will start a new row - Start -->
            <div class="col-12 d-xl-none"></div>
            <!-- Column break - Columns below this will start a new row - End -->

            <!-- Publish site column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Publish site column - End -->

            <!-- Price column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-50px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Price column - End -->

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

