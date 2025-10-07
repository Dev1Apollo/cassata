<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    $(function() {
        var table = $('#Datatable').DataTable({
            processing: true,
            serverSide: true,
            "bSort": false,
            ajax: "{{ url('user/indian-compliance/technical/BIA/report/show') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'vulnerability_name',
                    name: 'vulnerability_name'
                },
                {
                    data: 'asset_affected',
                    name: 'asset_affected'
                },
                {
                    data: 'business_function_impacted',
                    name: 'business_function_impacted'
                },
                {
                    data: 'operational_impact',
                    name: 'operational_impact',
                },

                {
                    data: 'financial_impact',
                    name: 'financial_impact',
                },
                {
                    data: 'reputational_impact',
                    name: 'reputational_impact',
                },
                {
                    data: 'regulatory_compliance_impact',
                    name: 'regulatory_compliance_impact',
                },
                {
                    data: 'recovery_time_objective',
                    name: 'recovery_time_objective',
                },
                {
                    data: 'recovery_point_objective',
                    name: 'recovery_point_objective',
                },

                {
                    data: 'risk_level',
                    name: 'risk_level',
                },
                {
                    data: 'mitigation_priority',
                    name: 'mitigation_priority',
                }
            ]
        });
    });
</script>