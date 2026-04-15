<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'user') {
    header('Location: ../index.php');
    exit;
}

$rentalId = $_GET['id'] ?? 0;
if (!$rentalId) {
    header('Location: my-rentals.php');
    exit;
}

require_once '../backend/connect.php';

// Fetch rental ensuring it belongs to the logged-in user
$userId = $_SESSION['user_id'];
$stmt = $conn->prepare("
    SELECT r.*, e.name AS equipment_name, e.serial_number, e.description,
           a.username AS approved_by_username
    FROM rentals r
    JOIN equipment e ON r.equipment_id = e.id
    LEFT JOIN users a ON r.approved_by = a.id
    WHERE r.id = ? AND r.user_id = ?
");
$stmt->bind_param("ii", $rentalId, $userId);
$stmt->execute();
$rental = $stmt->get_result()->fetch_assoc();

if (!$rental) {
    echo "Rental not found or you don't have permission.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Details - EquipRent</title>
    <link rel="stylesheet" href="./../assets/css/styles.css">
    <link rel="stylesheet" href="./../assets/fa/css/all.min.css">
</head>

<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">

        <?php include_once 'sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-6">
            <div class="mb-6 flex items-center gap-4">
                <a href="my-rentals.php" class="text-blue-600 hover:text-blue-900">
                    <i class="fas fa-arrow-left mr-2"></i>Back to My Rentals
                </a>
                <h1 class="text-2xl font-semibold text-gray-800">Rental Request #<?php echo $rentalId; ?></h1>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h2 class="text-lg font-medium text-gray-800 mb-3 border-b pb-2">Equipment</h2>
                        <p><span class="font-medium">Name:</span> <?php echo htmlspecialchars($rental['equipment_name']); ?></p>
                        <p><span class="font-medium">Serial Number:</span> <?php echo htmlspecialchars($rental['serial_number']); ?></p>
                        <p><span class="font-medium">Description:</span> <?php echo nl2br(htmlspecialchars($rental['description'] ?? 'N/A')); ?></p>
                    </div>

                    <div>
                        <h2 class="text-lg font-medium text-gray-800 mb-3 border-b pb-2">Rental Details</h2>
                        <p><span class="font-medium">Quantity:</span> <?php echo $rental['quantity']; ?></p>
                        <p><span class="font-medium">Requested:</span> <?php echo date('M j, Y g:i A', strtotime($rental['requested_at'])); ?></p>
                        <p><span class="font-medium">Status:</span>
                            <span class="px-2 py-1 text-xs rounded-full 
                            <?php echo $rental['request_status'] === 'approved' ? 'bg-green-100 text-green-800' : ($rental['request_status'] === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'); ?>">
                                <?php echo ucfirst($rental['request_status']); ?>
                            </span>
                        </p>
                        <?php if ($rental['request_status'] === 'approved'): ?>
                            <p><span class="font-medium">Rented At:</span> <?php echo $rental['rented_at'] ? date('M j, Y g:i A', strtotime($rental['rented_at'])) : 'N/A'; ?></p>
                            <p><span class="font-medium">Due Date:</span> <?php echo $rental['due_date'] ? date('M j, Y', strtotime($rental['due_date'])) : 'N/A'; ?></p>
                        <?php endif; ?>
                        <?php if ($rental['request_status'] === 'rejected'): ?>
                            <p class="mt-2"><span class="font-medium">Reason:</span> <?php echo nl2br(htmlspecialchars($rental['rejection_reason'])); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="md:col-span-2">
                        <h2 class="text-lg font-medium text-gray-800 mb-3 border-b pb-2">Return Information</h2>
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
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($rental['request_status'] === 'approved' && $rental['return_status'] === 'not_requested'): ?>
                    <div class="mt-6 border-t pt-4">
                        <button onclick="requestReturn(<?php echo $rentalId; ?>)" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            <i class="fas fa-undo-alt mr-2"></i>Request Return
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        let requestReturn = async (id) => {
            if (confirm('Confirm return request?')) {
                await fetch('../backend/user/request-return.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        rental_id: id
                    })
                }).then(res => res.json()).then(data => {
                    alert(data.message);
                    if (data.success) location.reload();
                });
            }
        };
    </script>
</body>

</html>