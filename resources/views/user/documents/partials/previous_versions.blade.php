<div class="form-group" style="display: none;">
    <label for="attribute-name" class="col-form-label required">{{__('Previous Versions')}}</label>
    <table class="table table-stripped table-bordered" id="PreviousVersionTable">
        <tr>
            <th width="15%">{{__('Version')}}</th>
            <th width="25%">{{__('Change Description')}}</th>
            <th width="15%">{{__('Prepared By')}}</th>
            <th width="15%">{{__('Reviewed By')}}</th>
            <th width="15%">{{__('Approved By')}}</th>
            <th width="15%">{{__('Released On')}}</th>
            <th width="5%">{{__('Actions')}}</th>
        </tr>
        <tr>
            <td>
                <input type="text" name="versions[]" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" placeholder="{{__('Version')}}">
            </td>
            <td>
                <input type="text" name="nature[]" class="form-control" placeholder="{{__('Change Description')}}">
            </td>
            <td>
                <input type="date" onclick="this.showPicker()" max="9999-12-31" name="prepared_date[]" id="preparedDate" class="form-control">
                <br>
                <input type="text" name="prepared_by[]" class="form-control" placeholder="{{__('Full Name')}}">
                <br>
                <input type="text" name="prepared_designation[]" class="form-control" placeholder="{{__('Role')}}">
            </td>
            <td>
                <input type="date" onclick="this.showPicker()" max="9999-12-31" name="reviewed_date[]" id="reviewedDate" class="form-control">
                <br>
                <input type="text" name="reviewed_by[]" class="form-control" placeholder="{{__('Full Name')}}">
                <br>
                <input type="text" name="reviewed_designation[]" class="form-control" placeholder="{{__('Role')}}">
            </td>
            <td>
                <input type="date" onclick="this.showPicker()" max="9999-12-31" name="approved_date[]" id="approvedDate" class="form-control">
                <br>
                <input type="text" name="approved_by[]" class="form-control" placeholder="{{__('Full Name')}}">
                <br>
                <input type="text" name="approved_designation[]" class="form-control" placeholder="{{__('Role')}}">
            </td>
            <td>
                <input type="date" onclick="this.showPicker()" max="9999-12-31" name="released_on[]" id="releasedOn" class="form-control">
            </td>
            <td>
                <a href="javascript:;" class="removeVersionRow" title="Clear">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="#854771" id="Broom--Streamline-Phosphor" height="16" width="16">
                        <desc>Broom Streamline Icon: https://streamlinehq.com</desc>
                        <path d="M15.24315625 14.777c-1.57874375 -0.769775 -2.48428125 -2.4199 -2.48428125 -4.5346875v-1.20925c0.00121875 -0.459125 -0.27900625 -0.87210625 -0.7061 -1.0406l-1.74319375 -0.69c-0.28546875 -0.1141875 -0.42543125 -0.43723125 -0.31350625 -0.72359375l1.49196875 -3.70893125c0.4269375 -1.02641875 -0.08461875 -2.2020375 -1.126675 -2.58925 -1.0008875 -0.366725 -2.11188125 0.129525 -2.506675 1.119675 -0.00028125 0.00279375 -0.00028125 0.00560625 0 0.0084l-1.47098125 3.724325c-0.11390625 0.2868875 -0.43853125 0.42744375 -0.7256875 0.31420625L3.8791375 4.72300625c-0.41954375 -0.17000625 -0.90026875 -0.0687125 -1.21555 0.256125 -1.47376875 1.5150625 -2.22115625 3.28555 -2.22115625 5.26248125 -0.003875 2.02305625 0.77850625 3.96845625 2.18196875 5.42553125 0.10626875 0.11109375 0.25355 0.1736 0.40728125 0.17285h11.96654375c0.43096875 -0.0004125 0.69986875 -0.46720625 0.48403125 -0.840225 -0.05576875 -0.09638125 -0.13901875 -0.17394375 -0.2391 -0.22276875ZM3.4613625 5.76290625l1.77818125 0.7207875c0.8634375 0.34543125 1.84320625 -0.07653125 2.18546875 -0.941225l1.469575 -3.70893125c0.17915 -0.427575 0.6627125 -0.6487125 1.07979375 -0.48985625 0.44853125 0.16641875 0.66761875 0.67336875 0.48145625 1.114075l-1.49756875 3.70823125c-0.3413875 0.861275 0.07913125 1.83633125 0.93983125 2.17916875l1.7411 0.68790625v1.27853125L2.6656875 6.722325c0.23856875 -0.34100625 0.50468125 -0.6618875 0.795675 -0.95941875Zm3.359025 8.9574125c-0.83351875 -0.7995375 -1.42399375 -1.81844375 -1.70330625 -2.93915 -0.1141125 -0.41558125 -0.63531875 -0.5517875 -0.9381625 -0.245175 -0.13626875 0.1379625 -0.1914375 0.33661875 -0.145825 0.52509375 0.24418125 0.964125 0.68125625 1.86875 1.28483125 2.65923125H3.2724125c-1.10415 -1.23014375 -1.71345625 -2.8257125 -1.71030625 -4.47870625 -0.00684375 -0.875825 0.177775 -1.7425625 0.54094375 -2.53956875l9.64321875 3.8572875c0.2099375 1.2596375 0.73898125 2.342925 1.53185625 3.1602875Z" stroke-width="0.0625"></path>
                    </svg>
                </a>
            </td>
        </tr>
    </table>
    <input type="button" class="btn btn-sm btn-primary" id="addNewPreviousVersion" value="Add More" />
</div>

<script>
    // Get today's date in YYYY-MM-DD format
    const today = new Date().toISOString().split('T')[0];
    // Set max attribute to today
    document.getElementById('preparedDate').setAttribute('max', today);
    document.getElementById('reviewedDate').setAttribute('max', today);
    document.getElementById('approvedDate').setAttribute('max', today);
    document.getElementById('releasedOn').setAttribute('max', today);
</script>