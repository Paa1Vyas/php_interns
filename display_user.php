<!DOCTYPE html>
<html>
<head>
    <title>Display users</title>
    <script src='http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js'>
        </script>
</head>
<body>
    <h3>Users</h3>
    <div id="resultBox">Loading...</div>

    <script>
        $(document).ready(function() {
            $.ajax({
                url: 'getusers.php',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    console.log(response);
                    const box = $('#resultBox');
                    box.empty();

                    if (response.status === 'success' && response.data.length > 0) {
                        let html = '<ul>';
                        $.each(response.data, function(index, user) {
                            html += '<li>' + user.name + ' - ' + user.email + ' (' + user.city + ')</li>';
                        });
                        html += '</ul>';
                        box.html(html);
                    } else {
                        box.text(response.message || 'No users found.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    $('#resultBox').text('Failed to load data.');
                }
            });
        });
    </script>
</body>
</html>
