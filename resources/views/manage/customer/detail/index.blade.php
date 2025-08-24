@extends('backend._base.content_tablelike')

@section('breadcrumbs')
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="{{route('manage.index')}}"> @lang('label.dashboard')</a></li>
        <li class="breadcrumb-item active">{{$customer_detail->name}} @lang('label.detail')</li>

    </ol>
@endsection

@section('content')

    <!-- Customer basic information - Start -->
    @relativeInclude('customer.basic-information')
    <!-- Customer basic information - End -->

    <!-- Usage histories - Start -->
    @relativeInclude('customer.usage-histories')
    <!-- Usage histories - End -->

    <!-- Search histories - Start -->
    @relativeInclude('customer.search-histories')
    <!-- Search histories - End -->

@endsection



@push('vue-scripts')
@include('vue.components.display-price.import')
@include('vue.components.display-area.import')
@include('vue.components.history-price-group.import')
@include('vue.components.history-land-group.import')

@include('vue.components.tablelike-scroller.import')
@include('vue.components.tablelike-placeholder-column.import')

<script> @minify
    (function( $, io, document, window, undefined ){
        router = {
        };

        store = {
        };

        mixin = {
            data: function(){
                return {
                    cust : @json( $customer_detail ),
                    cust_log : @json( $customer_log ),
                    history : @json( $customer_search_histories )
                }
            },

            mounted: function(){
            },

            computed: {
                customer : function() {
                    return this.cust;
                },
                flag: function(){ 
                    if( this.customer.flag  == 1 ) {
                        return 'fas fa-flag';
                    } else {
                        return 'far fa-flag';
                    }
                },
            },

            methods: {
                flagHandle: function(customer){
                    var vm = this;
                    const url =  customer.url.manage_flag;
                    var request = axios.post( url);
                    request.then( function( response ){
                        customer.flag = response.data.result;
                        var message = '@lang('label.SUCCESS_UPDATE_MESSAGE')';
                        vm.$toasted.show( message, {
                            type: 'success'
                        });
                    });
                }
            },

            watch: {
            }
        };
    }( jQuery, _, document, window ));
@endminify </script>
@endpush
