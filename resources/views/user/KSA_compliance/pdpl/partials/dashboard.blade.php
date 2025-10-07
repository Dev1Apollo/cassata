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
            border: 1px solid #000000;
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
        <table>
            <tr>
                <th colspan="4">
                    </h3>الدليل الإرشادي للتقييم الذاتي للمتطلبات الأساسية لنظام حماية البيانات الشخصية في المملكة العربية السعودية<h3>
                        <h3> Guidance Document regarding The Key Requirements of The Personal Data Protection Law of Saudi Arabia</h3>
                </th>
            </tr>
            <tr>
                <th></strong>قائمة المتطلبات الخاصة بنظام حماية البيانات الشخصية<strong>
                        <br /><strong> PDPL Requirements Checklist</strong>
                </th>
                <th colspan="2"></strong>رقم المتطلب<strong>
                        <br /><strong>Requirement No.</strong>
                </th>
                <th> <strong>المجال</strong><br />
                    <strong>Domain</strong>
                </th>
            </tr>
            @foreach($pdpls as $pdpl)
            <?php $iCounter = 0; ?>
            @foreach($pdpl['pdplDetail'] as $pdplDetail)
            <tr>
                <td>{!! $pdplDetail['PDPL_Requirement_Checklist'] !!}</td>
                @if($iCounter == 0)
                <td style="background-color: #9e9e9e52;" rowspan="2">{{ $pdplDetail['Requirement_No'] }}</td>
                @endif
                <td style="background-color: #9e9e9e52;">{{ $pdplDetail['Requirement_Clarification'] }}</td>
                @if($iCounter == 0)
                <td style="background-color: #004d25; color: white;" rowspan="2"><strong>{!! $pdpl['domain'] !!}<strong></td>
                @endif
                <?php $iCounter++; ?>
            </tr>
            @endforeach
            @endforeach
        </table>
    </div>
</div>