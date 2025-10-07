<style>

</style>
<div class="page-body">
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 10px;
        }

        th {
            background-color: #004d25;
            color: white;
        }

        .section-header {
            background-color: #7d5a00;
            color: white;
            font-weight: bold;
        }

        .domain-header {
            background-color: #006633;
            color: white;
            font-weight: bold;
            writing-mode: vertical-rl;
            text-align: center;
        }
    </style>
    <!-- <div class="container-fluid dmframe" style="background: #518c63; padding: 20px;"> -->
    <div class="container-fluid dmframe">
        <form id="DmfForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            <table>
                <tr>
                    <th colspan="7">
                        </h3>المتطلبات الأساسية للائحة التنفيذية لنظام حماية البيانات الشخصية<h3>
                            <h3>The Key Requirements of The Implementing Regulation of the Personal Data Protection Law</h3>
                    </th>
                </tr>
                <tr>
                    <th>
                        <strong>الإجراءات التصحيحية</strong><br />
                        <strong>Corrective Actions</strong>
                    </th>
                    <th>
                        <strong>تفاصيل حالة الالتزام الحالية</strong><br />
                        <strong>Details of The Current Compliance Status</strong>
                    </th>
                    <th>
                        <strong>التاريخ المتوقع للالتزام</strong><br />
                        <strong>Expected Date of Compliance</strong>
                    </th>
                    <th>
                        <strong>حالة الالتزام</strong>
                        <br /><strong>Compliance Status</strong>
                    </th>
                    <th></strong>قائمة المتطلبات الخاصة للائحة التنفيذية لنظام حماية البيانات الشخصية<strong>
                            <br /><strong>The Implementing Regulation of the Personal Data Protection Law Requirements Checklist</strong>
                    </th>
                    <th></strong>رقم المتطلب<strong>
                            <br /><strong>Requirement No.</strong>
                    </th>
                    <th> <strong>المادة</strong><br />
                        <strong>Article</strong>
                    </th>
                </tr>

                @foreach($pdpls as $pdpl)
                <?php $iCounter = 0; ?>
                @foreach($pdpl['pdplDetail'] as $pdplDetail)

                <tr>
                    @if($iCounter % 2 == 0)
                    <td rowspan="2">
                        <textarea name="corrective_actions[]" minlength="30" type="text" rows=3 class="form-control" placeholder="{{ __('Enter Corrective Actions') }}"></textarea>
                        <small class="text-muted">Minimum 30 characters required.</small>
                    </td>
                    @endif
                    @if($iCounter % 2 == 0)
                    <td rowspan="2">
                        <textarea name="detail_of_the_current_compliance_status[]" minlength="30" type="text" rows=3 class="form-control" placeholder="{{ __('Enter Details of The Current Compliance Status') }}"></textarea>
                        <small class="text-muted">Minimum 30 characters required.</small>
                    </td>
                    @endif
                    @if($iCounter % 2 == 0)
                    <td rowspan="2">
                        <input name="expected_date_of_Compliance[]" onclick="this.showPicker()" max="9999-12-31" type="date" class="form-control" placeholder="{{ __('Enter Expected date of Compliance') }}">
                    </td>
                    @endif
                    @if($iCounter % 2 == 0)
                    <td rowspan="2">
                        <select name="status" class="form-select">
                            <option value=""> Select Status</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    @endif
                    <td>
                        <p style="text-align: right;">{!! $pdplDetail['evaluation_regulation_personal_data_protection'] !!}</p>
                    </td>
                    @if($iCounter % 2 == 0)
                    <td style="background-color: #9e9e9e52;" rowspan="2">{{ $pdplDetail['evaluation_regulation_requirement'] }}</td>
                    @endif
                    @if($iCounter == 0)
                    <td style="background-color: #004d25; color: white;" rowspan="{{ count($pdpl['pdplDetail']) }}"><strong>{!! $pdpl['domain'] !!}</strong></td>
                    @endif
                    <?php $iCounter++; ?>
                </tr>
                @endforeach
                @endforeach
            </table>
            <div class="row g-0 mt-3">
                <div class="col-12 col-md-12 d-flex flex-column">
                    <div class="card-footer bg-transparent mt-auto">
                        <div class="btn-list justify-content-center">
                            <!-- <button type="submit" class="btn btn-primary">
                                    Submit
                                </button> -->
                            <button name="button_action" value="Save" type="submit" class="btn btn-primary">
                                Save
                            </button>
                            <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                                BASELINE
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>