@if (session()->has('success_message'))
    <script>
        window.onload = function() {
            window.dispatchEvent(new CustomEvent('showToast', {
                detail: {
                    type: 'success',
                    message: '{{ session('success_message') }}'
                }
            }));
        }
    </script>
@endif

@if (session()->has('error_message'))
    <script>
        window.onload = function() {
            window.dispatchEvent(new CustomEvent('showToast', {
                detail: {
                    type: 'error',
                    message: '{{ session('error_message') }}'
                }
            }));
        }
    </script>
@endif
