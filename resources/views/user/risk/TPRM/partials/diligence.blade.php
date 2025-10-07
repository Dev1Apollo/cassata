<div class="page-body">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                @include('user.risk.TPRM.partials.menu')

                <div id="table-default" class="table-responsive">
                    <table class="table table-stripped table-bordered" id="Datatable">
                        <thead class="text-center">
                            <tr>
                                <th>
                                    {{ __('Vendor ID') }}
                                </th>
                                <th>
                                    {{ __('TPRA ID') }}
                                </th>
                                <th>
                                    {{ __('Status') }}
                                </th>
                                <th>
                                    {{ __('Approved Date') }}
                                </th>
                                <th>
                                    {{ __('Actions') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="table-tbody text-center"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>