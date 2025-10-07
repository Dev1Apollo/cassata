<script>
    $(document).ready(function() {
        isBIA();
        $('#isBIA').on('change', function() {
            isBIA();
        });
    });

    function isBIA() {
        if ($('#isBIA').val() === 'Yes') {
            $('#div_bia').show();
        } else {
            $('#div_bia').hide();
        }
    }
</script>