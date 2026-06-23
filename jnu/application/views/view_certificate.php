<?php if ($reg): ?>
<style>
    .certificate-container {
        position: relative;
        width: 900px;
        margin: 0 auto;
        font-family: "Times New Roman", Georgia, serif;
        color: #000;
    }

    .certificate-text {
        position: absolute;
        top: 394px; /* adjust if needed */
        left: 50%;
        transform: translateX(-50%);
        width: 78%;
        font-size: 18px;
        line-height: 1.8;
        text-align: justify;
    }

    .certificate-text b {
        font-weight: 700;
    }

    .member-name {
        font-size: 20px;
        letter-spacing: 0.5px;
    }
    .certificate-actions {
    text-align: center;
    margin-top: 25px;
}

.btn-certificate {
    padding: 12px 26px;
    margin: 0 8px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Print */
.btn-print {
    background: #1e88e5;
    color: #fff;
}

.btn-print:hover {
    background: #1565c0;
}

/* Download */
.btn-download {
    background: #2e7d32;
    color: #fff;
}

.btn-download:hover {
    background: #1b5e20;
}

/* Back */
.btn-back {
    background: #6c757d;
    color: #fff;
}

.btn-back:hover {
    background: #495057;
}

/* Hide buttons while printing */
@media print {
    .certificate-actions {
        display: none !important;
    }
}


    @media print {
        .btn-print, .btn-back {
            display: none !important;
        }
    }
</style>

<div class="certificate-container" id="certificateArea">
    <!-- Background Image -->
    <img src="<?= base_url('uploads/img/page-banner/Certificate.png'); ?>" 
         alt="Certificate Background"
         style="width:100%; display:block;">

    <!-- Certificate Paragraph -->
    <div class="certificate-text">
        This is to certify that 
        <b class="member-name">
            Mr./Mrs./Miss/Dr. <?= strtoupper($reg->full_name); ?>
        </b>, 
        has registered as a member of the <b>Alumni Association of JNU Odisha</b>.  
        The member can be contacted at <b><?= $reg->contact_number; ?></b> and 
        via email <b><?= $reg->email; ?></b>.  
        The individual holds an <b><?= strtoupper($reg->type); ?></b> membership 
        and is entitled to all rights, privileges, and benefits associated with 
        the membership as per the association rules and regulations.
    </div>
</div>

<!-- Buttons -->
<div class="certificate-actions">
    <button onclick="window.print()" class="btn-certificate btn-print">
        🖨 Print
    </button>
<button onclick="downloadCertificate()" class="btn-certificate btn-download">
    ⬇ Download
</button>

   

    <button onclick="window.history.back()" class="btn-certificate btn-back">
        ← Back
    </button>
</div>


<?php else: ?>
    <p class="text-center text-danger">Registration details not found.</p>
<?php endif; ?>
<script>
function downloadCertificate() {
    const certificate = document.getElementById("certificateArea");

    html2canvas(certificate, {
        scale: 2,           // better quality
        useCORS: true,
        backgroundColor: null
    }).then(canvas => {
        const link = document.createElement("a");
        link.download = "certificate_<?= strtolower(str_replace(' ', '_', $reg->full_name)); ?>.png";
        link.href = canvas.toDataURL("image/png");
        link.click();
    });
}
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

