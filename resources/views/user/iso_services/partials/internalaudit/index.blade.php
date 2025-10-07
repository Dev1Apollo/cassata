<style>
td.background-wrap {
    white-space: normal !important;
    /* Allow wrapping */
    word-wrap: break-word;
    /* Support older browsers */
    word-break: break-word;
    /* Break long words */
}
</style>
<div class="page-body">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <div id="table-default" class="table-responsive">
                    <table class="table table-stripped table-bordered display nowrap" id="Datatable" style="width:100%">
                        <thead>
                            <tr>
                                <!-- <th width="5%" style="background-color: #B784A7; color: white;">
                                    {{ __('Sr No.') }}
                                </th> -->
                                <th width="5%" style="background-color: #B784A7; color: white;">
                                    {{ __('Internal Audit Report ID') }}
                                </th>
                                <th style="background-color: #B784A7; color: white;min-width: 20px;"
                                    class="text-center">{{ __('Background') }}</th>
                                <th style="background-color: #B784A7; color: white;" class="text-center">
                                    {{ __('Date') }}</th>
                                <th style="background-color: #B784A7; color: white;" class="text-center">
                                    {{ __('Actions') }}</th>
                            </tr>
                            <tr>
                                <td></td>
                                <td><input class="search form-control" type="text" placeholder="Search..."></td>
                                <td><select class="form-control search-month" id="month-filter">
                                        <option value="">All Months</option>
                                        <option value="01">January</option>
                                        <option value="02">February</option>
                                        <option value="03">March</option>
                                        <option value="04">April</option>
                                        <option value="05">May</option>
                                        <option value="06">June</option>
                                        <option value="07">July</option>
                                        <option value="08">August</option>
                                        <option value="09">September</option>
                                        <option value="10">October</option>
                                        <option value="11">November</option>
                                        <option value="12">December</option>
                                    </select></td>
                                <td></td>
                            </tr>
                        </thead>
                        <tbody class="table-tbody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>