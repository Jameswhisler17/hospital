<?php
session_start();
include('assets/inc/config.php');
include('assets/inc/checklogin.php');
check_login();
$doc_id = $_SESSION['doc_id'];

// Récupérer le numéro de paie depuis l'URL
$pay_number = $_GET['pay_number'];

// Récupérer la fiche de paie correspondante
$ret = "SELECT * FROM his_payrolls WHERE pay_number = ?";
$stmt = $mysqli->prepare($ret);
$stmt->bind_param('s', $pay_number);
$stmt->execute();
$res = $stmt->get_result();
$payroll = $res->fetch_object();
if (!$payroll) {
    exit("Fiche de paie introuvable.");
}

$mysqlDateTime = $payroll->pay_date_generated;
$taxRate = 16 / 100;
$salary = floatval($payroll->pay_emp_salary); // Conversion en nombre
$taxable_salary = $taxRate * $salary;
$net_salary = $salary - $taxable_salary;
?>

<!DOCTYPE html>
<html lang="en">
    <?php include('assets/inc/head.php'); ?>

    <body>
        <!-- Begin page -->
        <div id="wrapper">
            <!-- Topbar Start -->
            <?php include("assets/inc/nav.php"); ?>
            <!-- end Topbar -->

            <!-- Left Sidebar Start -->
            <?php include('assets/inc/sidebar.php'); ?>
            <!-- Left Sidebar End -->

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->
            <div class="content-page">
                <div class="content">
                    <!-- Start Content-->
                    <div class="container-fluid">
                        <!-- Page Title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box">
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Payrolls</a></li>
                                            <li class="breadcrumb-item active">Generate Payrolls</li>
                                        </ol>
                                    </div>
                                    <h4 class="page-title">Payroll</h4>
                                </div>
                            </div>
                        </div>
                        <!-- End Page Title --> 

                        <div class="row">
                            <div class="col-12">
                                <div class="card-box">
                                    <!-- Logo & Title -->
                                    <div class="clearfix">
                                        <div class="float-left">
                                            <img src="assets/images/logo-dark.png" alt="" height="20">
                                        </div>
                                        <div class="float-right">
                                            <h4 class="m-0 d-print-none"><?php echo htmlspecialchars($payroll->pay_doc_name); ?> Payroll</h4>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mt-3">
                                                <p><b></b></p>
                                                <p class="text-muted"></p>
                                            </div>
                                        </div><!-- end col -->
                                        <div class="col-md-4 offset-md-2">
                                            <div class="mt-3 float-right">
                                                <p class="m-b-10">
                                                    <strong>Generated Date :</strong>
                                                    <span class="float-right">
                                                        <?php echo date("d-m-Y - h:i:s", strtotime($mysqlDateTime)); ?>
                                                    </span>
                                                </p>
                                                <p class="m-b-10">
                                                    <strong>Payroll Status :</strong>
                                                    <span class="float-right">
                                                        <span class="badge badge-success"><?php echo htmlspecialchars($payroll->pay_status); ?></span>
                                                    </span>
                                                </p>
                                                <p class="m-b-10">
                                                    <strong>Payroll Number. :</strong>
                                                    <span class="float-right"><?php echo htmlspecialchars($payroll->pay_number); ?></span>
                                                </p>
                                                <p class="m-b-10">
                                                    <strong>Employee Number. :</strong>
                                                    <span class="float-right"><?php echo htmlspecialchars($payroll->pay_doc_number); ?></span>
                                                </p>
                                            </div>
                                        </div><!-- end col -->
                                    </div>
                                    <!-- end row -->

                                    <!-- Détails de la paie -->
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="table-responsive">
                                                <table class="table mt-4 table-centered table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Employee Department</th>
                                                            <th style="width: 10%">Salary</th>
                                                            <th style="width: 10%">(PAYE) Tax Rate</th>
                                                            <th style="width: 10%" class="text-right">Total Tax</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>
                                                                <?php
                                                                $doc_number = $_SESSION['doc_number'];
                                                                $ret = "SELECT * FROM his_docs WHERE doc_number = ?";
                                                                $stmt = $mysqli->prepare($ret);
                                                                $stmt->bind_param('s', $doc_number);
                                                                $stmt->execute();
                                                                $doc_res = $stmt->get_result();
                                                                if ($doc = $doc_res->fetch_object()) {
                                                                    echo "<b>" . htmlspecialchars($doc->doc_dept) . "</b>";
                                                                }
                                                                ?>
                                                            </td>
                                                            <td>$ <?php echo number_format($salary, 2); ?></td>
                                                            <td>16%</td>
                                                            <td class="text-right">$ <?php echo number_format($taxable_salary, 2); ?></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div> <!-- end table-responsive -->
                                        </div> <!-- end col -->
                                    </div>
                                    <!-- end row -->

                                    <!-- Résumé de la paie -->
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="clearfix pt-5">
                                                <h6 class="text-muted">Notes:</h6>
                                                <small class="text-muted">
                                                    <?php echo htmlspecialchars($payroll->pay_descr); ?>
                                                </small>
                                            </div>
                                        </div> <!-- end col -->
                                        <div class="col-sm-6">
                                            <div class="float-right">
                                                <p>
                                                    <b>Sub-total:</b>
                                                    <span class="float-right">$ <?php echo number_format($salary, 2); ?></span>
                                                </p>
                                                <p>
                                                    <b>PAYE Tax (16%) :</b>
                                                    <span class="float-right">$ <?php echo number_format($taxable_salary, 2); ?></span>
                                                </p>
                                                <h3>$ <?php echo number_format($net_salary, 2); ?></h3>
                                            </div>
                                            <div class="clearfix"></div>
                                        </div> <!-- end col -->
                                    </div>
                                    <!-- end row -->

                                    <div class="mt-4 mb-1">
                                        <div class="text-right d-print-none">
                                            <a href="javascript:window.print()" class="btn btn-primary waves-effect waves-light">
                                                <i class="mdi mdi-printer mr-1"></i> Print
                                            </a>
                                        </div>
                                    </div>
                                </div> <!-- end card-box -->
                            </div> <!-- end col -->
                        </div>
                        <!-- end row --> 
                    </div> <!-- container -->
                </div> <!-- content -->

                <!-- Footer Start -->
                <?php include("assets/inc/footer.php"); ?>
                <!-- end Footer -->
            </div>
            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->
        </div>
        <!-- END wrapper -->

        <!-- /Right-bar -->
        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <!-- Vendor js -->
        <script src="assets/js/vendor.min.js"></script>
        <!-- App js -->
        <script src="assets/js/app.min.js"></script>
    </body>
</html>
