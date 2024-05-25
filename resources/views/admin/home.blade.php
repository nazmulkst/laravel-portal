<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <!-- <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in as Admin!") }}
                </div>
            </div>
        </div>
    </div> -->
    <div class="container">
        <div class="row">
            <div class="col-3">
                <div class="notificationCard">
                    <div class="notificationHeader">
                        <span class="notificationText">Total Dealer</span>
                        <span class="notificationIcon"><i class="fa fa-id-card" aria-hidden="true"></i></span>
                    </div>
                    <div class="notificationValue">
                        {{$totalDealer}}
                        <i class="fa fa-line-chart"></i>
                    </div>
                </div>
            </div>
            <div class="col-3">
                <div class="notificationCard">
                    <div class="notificationHeader">
                        <span class="notificationText">Total Supplier</span>
                        <span class="notificationIcon"><i class="fa fa-id-card" aria-hidden="true"></i></span>
                    </div>
                    <div class="notificationValue">
                        {{$totalSupplier}}
                        <i class="fa fa-line-chart"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
