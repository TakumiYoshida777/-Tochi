<script type="text/x-template" id="tablelike-placeholder-column-tpl">
  <div class="row mx-0 flex-nowrap flex-grow-1">
    <div class="px-0 col-100px border-right d-xl-none">
      <div class="w-100 py-1 px-2 glimmer-bar"></div>
    </div>
    <div class="px-0 col col-xl-12 overflow-hidden">
      <div class="w-100 py-1 px-2 glimmer-bar"></div>
    </div>
  </div>
</script>

<script> @minify
  (function( $, io, document, window, undefined ){
    Vue.component( 'PlaceholderColumn', {
      template: '#tablelike-placeholder-column-tpl',
    });
  }( jQuery, _, document, window ));
@endminify </script>