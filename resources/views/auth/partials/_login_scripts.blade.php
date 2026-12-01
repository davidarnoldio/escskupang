    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const toggleBtn =
                document.getElementById('togglePasswordBtn');

            const passInput =
                document.getElementById('password');


            if (toggleBtn && passInput) {

                toggleBtn.addEventListener('click', function () {

                    if (!window.Alpine) {

                        if (passInput.type === 'password') {

                            passInput.type = 'text';

                        } else {

                            passInput.type = 'password';

                        }

                    }

                });

            }

        });

    </script>
