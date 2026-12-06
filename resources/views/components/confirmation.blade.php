<script>
    document.addEventListener('livewire:load', function() {
        Livewire.on('confirmDelete', (brandId, confirmationOptions, functionName) => {
            const defaultOptions = {
                title: 'Are you sure?',
                text: 'Brand will be deleted permanently!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete!',
                cancelButtonText: 'Back'
            };

            const mergedOptions = Object.assign(defaultOptions, confirmationOptions);

            Swal.fire(mergedOptions).then((result) => {
                if (result.isConfirmed) {
                    @this.call(functionName, brandId);
                }
            });
        });
        Livewire.on('confirmation', (confirmationOptions, functionName, ...args) => {
            const defaultOptions = {
                title: 'Are you sure?',
                text: 'Successfully done',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Confirm',
                cancelButtonText: 'Cancel'
            };

            const mergedOptions = Object.assign(defaultOptions, confirmationOptions);

            Swal.fire(mergedOptions).then((result) => {
                if (result.isConfirmed) {
                    @this.call(functionName, ...
                        args); // This passes all arguments (like $index) to the method
                }
            });
        });
    });
</script>
