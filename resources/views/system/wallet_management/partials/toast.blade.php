@if(session('wm_success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Toastify({
            text: @json(session('wm_success')),
            duration: 4000,
            gravity: 'top',
            position: '{{ app()->getLocale() === "ar" ? "left" : "right" }}',
            backgroundColor: '#16a34a',
            stopOnFocus: true,
        }).showToast();
    });
</script>
@endif
