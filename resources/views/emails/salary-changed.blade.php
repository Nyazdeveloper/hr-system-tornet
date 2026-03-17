<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Update Notification</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 580px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        .header { background: #27ae60; padding: 28px 32px; }
        .header h1 { color: #fff; margin: 0; font-size: 20px; }
        .body { padding: 28px 32px; color: #333; }
        .body p { line-height: 1.6; }
        .salary-box { display: flex; gap: 16px; margin: 20px 0; }
        .salary-card { flex: 1; padding: 16px; border-radius: 6px; text-align: center; }
        .salary-card.old { background: #fff3f3; border: 1px solid #f5c6c6; }
        .salary-card.new { background: #f0fff4; border: 1px solid #a8e6bc; }
        .salary-card .label { font-size: 12px; color: #888; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 6px; }
        .salary-card .amount { font-size: 22px; font-weight: bold; }
        .salary-card.old .amount { color: #c0392b; }
        .salary-card.new .amount { color: #27ae60; }
        .footer { background: #f0f0f0; padding: 16px 32px; font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💰 Salary Update Notification</h1>
        </div>
        <div class="body">
            <p>Hi <strong>{{ $employee->name }}</strong>,</p>
            <p>Your salary has been updated. Here is a summary of the change:</p>
            <div class="salary-box">
                <div class="salary-card old">
                    <div class="label">Previous Salary</div>
                    <div class="amount">${{ number_format($oldSalary, 2) }}</div>
                </div>
                <div class="salary-card new">
                    <div class="label">New Salary</div>
                    <div class="amount">${{ number_format($newSalary, 2) }}</div>
                </div>
            </div>
            @php $diff = $newSalary - $oldSalary; @endphp
            <p>
                Your salary has
                @if($diff > 0)
                    <strong style="color:#27ae60">increased by ${{ number_format(abs($diff), 2) }}</strong>.
                @else
                    <strong style="color:#c0392b">decreased by ${{ number_format(abs($diff), 2) }}</strong>.
                @endif
            </p>
            <p>If you have any questions, please contact your manager or HR.</p>
        </div>
        <div class="footer">
            This is an automated notification from the HR Management System.
        </div>
    </div>
</body>
</html>