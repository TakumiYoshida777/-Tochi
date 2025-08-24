<script type="text/x-template" id="generic-display-price-tpl">

  <!-- When both empty - Start -->
  <span v-if="isEmptyMin && isEmptyMax">@lang('label.none')</span>
  <!-- When both empty - End -->

  <!-- Otherwise - Start -->
  <span v-else>

    <!-- Min price - Start -->
    <template v-if="!isEmptyMin">
      <span>@{{ minValue | toMan | numeral('0,0.[00]') }}</span><span style="font-size:80%">万</span>
    </template>
    <!-- Min price - End -->

    <!-- If both is not null -->
    <span v-if="!isEmptyMin && !isEmptyMax">~</span>

    <!-- Max price - Start -->
    <template v-if="!isEmptyMax">
      <span>@{{ maxValue | toMan | numeral('0,0.[00]') }}</span><span style="font-size:80%">万</span>
    </template>
    <!-- Max price - End -->

  </span>
  <!-- Otherwise - End -->

</script>

<script> @minify
  (function( $, io, document, window, undefined ){
    Vue.component( 'DisplayPrice', {

      // Template name
      template: '#generic-display-price-tpl',

      // Aavailable properties
      props: {
        min: { required: true, default: null },
        max: { required: true, default: null },
      },

      // Computed properties
      computed: {

        // Min and max value
        minValue: function(){ return Number( this.min )},
        maxValue: function(){ return Number( this.max )},

        // Empty flags
        isEmptyMin: function(){ return this.min === null },
        isEmptyMax: function(){ return this.max === null },

      },

    });
  }( jQuery, _, document, window ));
@endminify </script>
