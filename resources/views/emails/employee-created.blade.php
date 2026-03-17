<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Employee Added</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 580px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        .header { background: #2d6cdf; padding: 28px 32px; }
        .header h1 { color: #fff; margin: 0; font-size: 20px; }
        .body { padding: 28px 32px; color: #333; }
        .body p { line-height: 1.6; }
        .details { background: #f8f9ff; border-left: 4px solid #2d6cdf; padding: 16px 20px; border-radius: 4px; margin: 20px 0; }
        .details table { width: 100%; border-collapse: collapse; }
        .details td { padding: 6px 0; font-size: 14px; }
        .details td:first-child { color: #666; width: 40%; }
        .details td:last-child { font-weight: bold; color: #111; }
        .footer { background: #f0f0f0; padding: 16px 32px; font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👤 New Employee Added to Your Team</h1>
        </div>
        <div class="body">
            <p>Hi <strong>{{ $manager->name }}</strong>,</p>
            <p>A new employee has just been added to your team. Here are their details:</p>
            <div class="details">
                <table>
                    <tr>
                        <td>Name</td>
                        <td>{{ $employee->name }}</td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td>{{ $employee->email }}</td>
                    </tr>
                    <tr>
                        <td>Salary</td>
                        <td>${{ number_format($employee->salary, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Position</td>
                        <td>{{ $employee->position?->name ?? 'N/A' }}</td>
                    </tr>
                </table>
            </div>
            <p>Please reach out to welcome them to the team.</p>
        </div>
        <div class="footer">
            This is an automated notification from the HR Management System.
        </div>
    </div>
</body>
</html>