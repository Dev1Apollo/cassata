<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internal Audit Report</title>
    <link rel="stylesheet" href="styles.css">
</head>
<style type="text/css">
    /* Basic Reset */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* Body Styling */
    body {
        font-family: Arial, sans-serif;
        line-height: 1.6;
        background-color: #f4f4f4;
        color: #333;
        padding: 20px;
    }

    /* Header Styling */
    header {
        background-color: #3175B7;
        color: white;
        padding: 10px 0;
        text-align: center;
        margin-bottom: 20px;
    }

    /* Section Styling */
    section {
        background-color: white;
        margin: 10px 0;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    /* Section Headings */
    section h2 {
        margin-bottom: 10px;
        color: #3175B7;
    }

    .box-container {
        display: inline-block;
        width: 450px;
    }

    .box {
        padding: 20px;
        margin: 10px;
        border: 1px solid #000;
        background-color: #f0f0f0;
        text-align: center;
        width: 33%;
        box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
    }

    table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        width: 100%;
    }

    td,
    th {
        border: 1px solid #dddddd;
        text-align: left;
        padding: 8px;
    }
</style>

<body>
    <header>
        <h1>{{$title}}</h1>
    </header>
    <section>
        <h2>REPORT DISCLAIMER</h2>
        <p><?php echo $auditData['report_disclaimer'] ?></p>
    </section>
    <section>
        <h2>BACKGROUND</h2>
        <p><?php echo $auditData['background'] ?></p>
    </section>
    <section>
        <h2>1.2 INTERNAL AUDIT RATIONAL</h2>
        <p><?php echo $auditData['internal_audit_rational'] ?></p>
    </section>
    <section>
        <h2>1.3 INTERNAL AUDIT STATEMENT</h2>
        <p><?php echo $auditData['internal_audit_statement'] ?></p>
    </section>
    <section>
        <h2>1.4 INTERNAL AUDIT – METHODOLOGY</h2>
        <p><?php echo $auditData['internal_audit_methodology'] ?></p>
    </section>
    <section>
        <h2>Departments</h2>
        <div class="box-container">
            @foreach($auditData['audit_departments'] as $department)
            <div class="box">{{$department['department']['name']}}</div>
            @endforeach
        </div>
    </section>
    <section>
        <h2>1.5 PRINCIPLES OF INTERNAL AUDITING</h2>
        <p><?php echo $auditData['principle_of_internal_auditing'] ?></p>
    </section>
    <section>
        <h2>SCOPE</h2>
        <p><?php echo $auditData['scope'] ?></p>
    </section>
    <section>
        <h2>Audit Details</h2>
        <table>
            <tr>
                <th>Department</th>
                <th>Project/Process</th>
                <th>Audit Date</th>
                <th>Timing</th>
                <th>Auditor Inputs / Remarks</th>
                <th>Status</th>
            </tr>
            @foreach($auditData['audit_departments'] as $department)
            <tr>
                <td>{{$department['department']['name']}}</td>
                <td>{{$department['project']}}</td>
                <td>{{$department['audit_date']}}</td>
                <td>
                    From Time : {{$department['from_audit_time']}}
                    <br>
                    To Time : {{$department['to_audit_time']}}
                </td>
                <td>{{$department['auditor_remarks']}}</td>
                <td>{{$department['status']}}</td>
            </tr>
            @endforeach
        </table>
    </section>
    <section>
        <h2>EXECUTIVE SUMMARY</h2>
        <p><?php echo $auditData['executive_summary'] ?></p>
    </section>
    <section>
        <h2>Over All Rating</h2>
        <p><?php echo $auditData['overall_rating'] ?></p>
    </section>
    <section>
        @if(!empty($auditData['audit_controls']))
        <h2>Control Summary Of Observations</h2>
        <table>
            <tr>
                <th>Control Number</th>
                <th>Control Name</th>
                <th>Control Description</th>
                <th>Status</th>
            </tr>
            @foreach($auditData['audit_controls'] as $auditControl)
            <tr>
                <td>{{$auditControl['control_no']}}</td>
                <td>{{$auditControl['control_name']}}</td>
                <td>{{$auditControl['control_description']}}</td>
                <td>{{$auditControl['status']}}</td>
            </tr>
            @endforeach
        </table>
        @endif
        @if(!empty($auditData['audit_clause']))
        <h2>Clause Summary Of Observations</h2>
        <table>
            <tr>
                <th>Clause No</th>
                <th>Sub Clause Number</th>
                <th>Clause Name</th>
                <th>Status</th>
            </tr>
            @foreach($auditData['audit_clause'] as $auditControl)
            <tr>
                <td>{{$auditControl['clause_no']}}</td>
                <td>{{$auditControl['sub_clause_no']}}</td>
                <td>{{$auditControl['clause_name']}}</td>
                <td>{{$auditControl['status']}}</td>
            </tr>
            @endforeach
        </table>
        @endif
    </section>
</body>

</html>