<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include('../config/db.php');
include('sidebar.php');
?>

<div style="margin-left:220px; padding:20px;">

<?php
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die('Asset ID is required');
}

$id = intval($_GET['id']);

// Load asset data
$stmt = $conn->prepare("SELECT id, asset_id, asset_name, category, serial_number, status, assigned_to FROM assets WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$asset = $result->fetch_assoc();
$stmt->close();

if (!$asset) {
    die('Asset not found');
}

// Generate QR code data (using asset ID)
$qrData = "ASSET|ID:" . $asset['id'] . "|CODE:" . $asset['asset_id'] . "|NAME:" . $asset['asset_name'];
$qrEncoded = urlencode($qrData);
$barcodeData = $asset['asset_id'];
?>

<h2>QR Code & Barcode - <?php echo htmlspecialchars($asset['asset_name']); ?></h2>

<div style="margin:30px 0; padding:20px; background:white; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
    
    <div style="display:flex; gap:40px; margin-bottom:30px;">
        
        <div style="flex:1; text-align:center;">
            <h3>QR Code</h3>
            <div id="qrcodeContainer" style="padding:20px; background:white; border:2px solid #ddd; border-radius:8px; display:inline-block;">
                <canvas id="qrcode"></canvas>
            </div>
            <p style="margin-top:15px; color:#666;">Scan to view asset details</p>
            <button onclick="printQR('qrcodeContainer')" style="padding:10px 20px; background:#007bff; color:white; border:none; border-radius:4px; cursor:pointer; margin-top:10px;">🖨️ Print QR Code</button>
        </div>
        
        <div style="flex:1; text-align:center;">
            <h3>Barcode</h3>
            <div id="barcodeContainer" style="padding:20px; background:white; border:2px solid #ddd; border-radius:8px; display:inline-block;">
                <canvas id="barcode"></canvas>
            </div>
            <p style="margin-top:15px; color:#666;">Asset ID: <strong><?php echo htmlspecialchars($asset['asset_id']); ?></strong></p>
            <button onclick="printBarcode('barcodeContainer')" style="padding:10px 20px; background:#007bff; color:white; border:none; border-radius:4px; cursor:pointer; margin-top:10px;">🖨️ Print Barcode</button>
        </div>
        
    </div>
    
    <div style="padding:20px; background:#f8f9fa; border-radius:8px; margin-bottom:20px;">
        <h4>Asset Information</h4>
        <table style="width:100%; border-collapse:collapse;">
            <tr style="border-bottom:1px solid #ddd;">
                <td style="padding:10px; font-weight:bold; width:150px;">Asset ID:</td>
                <td style="padding:10px;"><?php echo htmlspecialchars($asset['asset_id']); ?></td>
            </tr>
            <tr style="border-bottom:1px solid #ddd;">
                <td style="padding:10px; font-weight:bold;">Asset Name:</td>
                <td style="padding:10px;"><?php echo htmlspecialchars($asset['asset_name']); ?></td>
            </tr>
            <tr style="border-bottom:1px solid #ddd;">
                <td style="padding:10px; font-weight:bold;">Category:</td>
                <td style="padding:10px;"><?php echo htmlspecialchars($asset['category']); ?></td>
            </tr>
            <tr style="border-bottom:1px solid #ddd;">
                <td style="padding:10px; font-weight:bold;">Serial Number:</td>
                <td style="padding:10px;"><?php echo htmlspecialchars($asset['serial_number']); ?></td>
            </tr>
            <tr style="border-bottom:1px solid #ddd;">
                <td style="padding:10px; font-weight:bold;">Status:</td>
                <td style="padding:10px;"><?php echo htmlspecialchars($asset['status']); ?></td>
            </tr>
            <tr>
                <td style="padding:10px; font-weight:bold;">Assigned To:</td>
                <td style="padding:10px;"><?php echo htmlspecialchars($asset['assigned_to']); ?></td>
            </tr>
        </table>
    </div>
    
    <div style="text-align:center;">
        <a href="view_assets.php" style="padding:10px 20px; background:#6c757d; color:white; text-decoration:none; border-radius:4px; display:inline-block;">← Back to Assets</a>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

<script>
// Generate QR Code
const qrData = "<?php echo $qrEncoded; ?>";
const qr = new QRCode(document.getElementById("qrcode"), {
    text: decodeURIComponent(qrData),
    width: 200,
    height: 200,
    colorDark: "#000000",
    colorLight: "#ffffff",
    correctLevel: QRCode.CorrectLevel.H
});

// Generate Barcode
JsBarcode("#barcode", "<?php echo htmlspecialchars($asset['asset_id']); ?>", {
    format: "code128",
    width: 2,
    height: 100,
    displayValue: true,
    fontSize: 16
});

// Print QR Code
function printQR(elemId) {
    const printWindow = window.open('', '', 'width=400,height=500');
    const element = document.getElementById(elemId);
    const canvas = element.querySelector('canvas');
    
    printWindow.document.write('<html><head><title>QR Code - <?php echo htmlspecialchars($asset['asset_name']); ?></title></head><body>');
    printWindow.document.write('<div style="text-align:center; padding:20px;">');
    printWindow.document.write('<h2><?php echo htmlspecialchars($asset['asset_name']); ?></h2>');
    printWindow.document.write('<p>Asset ID: <?php echo htmlspecialchars($asset['asset_id']); ?></p>');
    printWindow.document.write(canvas.outerHTML);
    printWindow.document.write('<p style="margin-top:20px;">Scan this QR code to view asset details</p>');
    printWindow.document.write('</div></body></html>');
    printWindow.document.close();
    printWindow.print();
}

// Print Barcode
function printBarcode(elemId) {
    const printWindow = window.open('', '', 'width=400,height=500');
    const element = document.getElementById(elemId);
    const canvas = element.querySelector('canvas');
    
    printWindow.document.write('<html><head><title>Barcode - <?php echo htmlspecialchars($asset['asset_name']); ?></title></head><body>');
    printWindow.document.write('<div style="text-align:center; padding:20px;">');
    printWindow.document.write('<h2><?php echo htmlspecialchars($asset['asset_name']); ?></h2>');
    printWindow.document.write(canvas.outerHTML);
    printWindow.document.write('<p style="margin-top:20px;">Asset ID: <?php echo htmlspecialchars($asset['asset_id']); ?></p>');
    printWindow.document.write('</div></body></html>');
    printWindow.document.close();
    printWindow.print();
}
</script>

</div>
