<div class="page-body">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <div id="table-default" class="table-responsive">
                    <table class="table table-stripped table-bordered display nowrap" id="Datatable" style="width:100%">
                        <thead>
                            <tr>
                                <!-- <th width="5%"  style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
                                {{ __('Sr No.') }}
                            </th> -->
                                <th width="5%"
                                    style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
                                    {{ __('Iso MRR ID') }}
                                </th>

                                <th class="text-center"
                                    style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
                                    {{ __('Type') }}</th>
                                <th class="text-center"
                                    style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
                                    {{ __('Date') }}</th>
                                <th style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
                                    {{ __('Mode of Meeting') }}</th>
                                <!-- <th style="min-width: 100px"   class="text-center">{{ __('Internal Audit') }}</th>
                            <th class="text-center">{{ __('Compliance') }}</th> -->
                                <th class="text-center"
                                    style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
                                    {{ __('Actions') }}</th>
                            </tr>
                            <tr>
                                <td></td>
                                <td>
                                    <select class="form-select search" aria-label="Floating label select example">
                                        <option value="">Select All</option>
                                        <option value="Management Review Meeting">Management Review Meeting</option>
                                        <option value="Management Circular">Management Circular</option>
                                    </select>
                                </td>
                                <td>

                                </td>
                                <td>
                                    <!-- <input class="search form-control" type="text" placeholder="Mode of Meeting"> -->
                                    <select class="form-select search" aria-label="Floating label select example">
                                        <option value="">Select All</option>
                                        <option value="Online">Online</option>
                                        <option value="Offline">Offline</option>
                                        <option value="Hybrid">Hybrid</option>
                                    </select>
                                </td>
                                <!-- <td><input class="search form-control" type="text" placeholder="Internal Audit"></td>
                            <td>
                                <input class="search form-control" type="text" placeholder="Compliance">
                            </td> -->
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