<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$rentalId = $_GET['id'] ?? 0;
if (!$rentalId) {
    header('Location: rentals.php');
    exit;
}

require_once '../backend/connect.php';

// Fetch rental details with joins
$stmt = $conn->prepare("
    SELECT r.*, 
           e.name AS equipment_name, e.serial_number, e.condition AS equipment_condition,
           u.username AS user_username, u.firstname, u.lastname, u.email,
           a.username AS approved_by_username,
           c.username AS confirmed_by_username
    FROM rentals r
    JOIN equipment e ON r.equipment_id = e.id
    JOIN users u ON r.user_id = u.id
    LEFT JOIN users a ON r.approved_by = a.id
    LEFT JOIN users c ON r.return_confirmed_by = c.id
    WHERE r.id = ?
");
$stmt->bind_param("i", $rentalId);
$stmt->execute();
$rental = $stmt->get_result()->fetch_assoc();

if (!$rental) {
    echo "Rental not found.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Details - Admin</title>
    <link rel="stylesheet" href="./../assets/css/styles.css">
    <link rel="stylesheet" href="./../assets/fa/css/all.min.css">
</head>
<body class="bg-gray-100">

<div class="flex h-screen overflow-hidden">

    <?php include_once 'sidebar.php'; ?>

    <main class="flex-1 overflow-y-auto p-6">
        <div class="mb-6 flex items-center gap-4">
            <a href="rentals.php" class="text-blue-600 hover:text-blue-900">
                <i class="fas fa-arrow-left mr-2"></i>Back to Rentals
            </a>
            <h1 class="text-2xl font-semibold text-gray-800">Rental Request #<?php echo $rentalId; ?></h1>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Equipment Information -->
                <div>
                    <h2 class="text-lg font-medium text-gray-800 mb-3 border-b pb-2">Equipment Details</h2>
                    <p><span class="font-medium">Name:</span> <?php echo htmlspecialchars($rental['equipment_name']); ?></p>
                    <p><span class="font-medium">Serial Number:</span> <?php echo htmlspecialchars($rental['serial_number']); ?></p>
                    <p><span class="font-medium">Condition:</span> <?php echo htmlspecialchars($rental['equipment_condition']); ?></p>
                </div>

                <!-- User Information -->
                <div>
                    <h2 class="text-lg font-medium text-gray-800 mb-3 border-b pb-2">User Details</h2>
                    <p><span class="font-medium">Name:</span> <?php echo htmlspecialchars($rental['firstname'] . ' ' . $rental['lastname']); ?></p>
                    <p><span class="font-medium">Username:</span> <?php echo htmlspecialchars($rental['user_username']); ?></p>
                    <p><span class="font-medium">Email:</span> <?php echo htmlspecialchars($rental['email']); ?></p>
                </div>

                <!-- Rental Information -->
                <div class="md:col-span-2">
                    <h2 class="text-lg font-medium text-gray-800 mb-3 border-b pb-2">Rental Information</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <p><span class="font-medium">Quantity:</span> <?php echo $rental['quantity']; ?></p>
                        <p><span class="font-medium">Requested:</span> <?php echo date('M j, Y g:i A', strtotime($rental['requested_at'])); ?></p>
                        <p><span class="font-medium">Request Status:</span> 
                            <span class="px-2 py-1 text-xs rounded-full 
                                <?php echo $rental['request_status'] === 'approved' ? 'bg-green-100 text-green-800' : 
                                          ($rental['request_status'] === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'); ?>">
                                <?php echo ucfirst($rental['request_status']); ?>
                            </span>
                        </p>
                        <?php if ($rental['request_status'] === 'approved'): ?>
                            <p><span class="font-medium">Approved By:</span> <?php echo htmlspecialchars($rental['approved_by_username'] ?? 'N/A'); ?></p>
                            <p><span class="font-medium">Approved At:</span> <?php echo $rental['approved_at'] ? date('M j, Y g:i A', strtotime($rental['approved_at'])) : 'N/A'; ?></p>
                            <p><span class="font-medium">Rented At:</span> <?php echo $rental['rented_at'] ? date('M j, Y g:i A', strtotime($rental['rented_at'])) : 'N/A'; ?></p>
                            <p><span class="font-medium">Due Date:</span> <?php echo $rental['due_date'] ? date('M j, Y', strtotime($rental['due_date'])) : 'N/A'; ?></p>
                        <?php endif; ?>
                        <?php if ($rental['request_status'] === 'rejected'): ?>
                            <p class="md:col-span-2"><span class="font-medium">Rejection Reason:</span> <?php echo nl2br(htmlspecialchars($rental['rejection_reason'])); ?></p>
                        <?php endif; ?>

                        <p><span class="font-medium">Return Status:</span> 
                            <?php 
                                $returnText = ucfirst(str_replace('_', ' ', $rental['return_status'] ?? 'not_requested'));
                                $returnClass = 'bg-gray-100 text-gray-800';
                                if ($rental['return_status'] === 'pending') $returnClass = 'bg-blue-100 text-blue-800';
                                if ($rental['return_status'] === 'confirmed') $returnClass = 'bg-green-100 text-green-800';
                            ?>
                            <span class="px-2 py-1 text-xs rounded-full <?php echo $returnClass; ?>">
                                <?php echo $returnText; ?>
                            </span>
                        </p>
                        <?php if ($rental['return_status'] === 'pending' || $rental['return_status'] === 'confirmed'): ?>
                            <p><span class="font-medium">Return Requested:</span> <?php echo $rental['return_requested_at'] ? date('M j, Y g:i A', strtotime($rental['return_requested_at'])) : 'N/A'; ?></p>
                        <?php endif; ?>
                        <?php if ($rental['return_status'] === 'confirmed'): ?>
                            <p><span class="font-medium">Returned At:</span> <?php echo $rental['returned_at'] ? date('M j, Y g:i A', strtotime($rental['returned_at'])) : 'N/A'; ?></p>
                            <p><span class="font-medium">Confirmed By:</span> <?php echo htmlspecialchars($rental['confirmed_by_username'] ?? 'N/A'); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Action buttons -->
            <div class="mt-6 border-t pt-4 flex gap-3">
                <?php if ($rental['request_status'] === 'pending'): ?>
                    <button onclick="approveRental(<?php echo $rentalId; ?>)" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Approve</button>
                    <button onclick="openRejectModal(<?php echo $rentalId; ?>)" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Reject</button>
                <?php elseif ($rental['request_status'] === 'approved' && $rental['return_status'] === 'pending'): ?>
                    <button onclick="confirmReturn(<?php echo $rentalId; ?>)" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Confirm Return</button>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<!-- Rejection Modal (similar to rentals page) -->
<div id="rejectModal" class="fixed inset-0 bg-gray-800/50 backdrop-blur flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-lg w-full max-w-md">
        <h2 class="text-xl font-semibold p-6 pb-2">Reject Rental Request</h2>
        <div class="max-h-[80vh] overflow-y-auto px-6 pt-1 pb-5">
            <form id="rejectForm">
                <input type="hidden" id="rejectRentalId" value="<?php echo $rentalId; ?>">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Reason for rejection</label>
                    <textarea id="rejectionReason" rows="3" required class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" id="closeRejectModalBtn" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const rejectModal = document.getElementById('rejectModal');
    const closeRejectBtn = document.getElementById('closeRejectModalBtn');
    const rejectForm = document.getElementById('rejectForm');

    let approveRental = async (id) => {
        if (confirm('Approve this rental?')) {
            await fetch('../backend/admin/rental-approve.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({id: id})
            }).then(res => res.json()).then(data => {
                alert(data.message);
                if (data.success) location.reload();
            });
        }
    };

    let openRejectModal = (id) => {
        document.getElementById('rejectRentalId').value = id;
        rejectModal.classList.remove('hidden');
    };

    let confirmReturn = async (id) => {
        if (confirm('Confirm return?')) {
            await fetch('../backend/admin/rental-confirm-return.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({id: id})
            }).then(res => res.json()).then(data => {
                alert(data.message);
                if (data.success) location.reload();
            });
        }
    };

    rejectForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const id = document.getElementById('rejectRentalId').value;
        const reason = document.getElementById('rejectionReason').value;
        fetch('../backend/admin/rental-reject.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id: id, reason: reason})
        }).then(res => res.json()).then(data => {
            alert(data.message);
            if (data.success) location.reload();
        });
    });

    closeRejectBtn.addEventListener('click', () => rejectModal.classList.add('hidden'));
    rejectModal.addEventListener('click', (e) => { if (e.target === rejectModal) rejectModal.classList.add('hidden'); });
</script>
</body>
</html>