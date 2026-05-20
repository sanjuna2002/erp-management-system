<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">

    <div class="container">

        <!-- LOGO -->

        <a class="navbar-brand fw-bold"
           href="/erp_system/index.php">

            ERP System

        </a>

        <!-- TOGGLER -->

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- NAVIGATION -->

        <div class="collapse navbar-collapse"
             id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <!-- HOME -->

                <li class="nav-item">

                    <a class="nav-link"
                       href="/erp_system/index.php">

                        Home

                    </a>

                </li>

                <!-- CUSTOMER -->

                <li class="nav-item">

                    <a class="nav-link"
                       href="/erp_system/modules/customers/customer.php">

                        Customer

                    </a>

                </li>

                <!-- ITEM DROPDOWN -->

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown">

                        Item

                    </a>

                    <ul class="dropdown-menu">

                        <!-- ITEMS -->

                        <li>

                            <a class="dropdown-item"
                               href="/erp_system/modules/item/item.php">

                                Items

                            </a>

                        </li>

                        <!-- CATEGORIES -->

                        <li>

                            <a class="dropdown-item"
                               href="/erp_system/modules/item/item_category/category.php">

                                Categories

                            </a>

                        </li>

                        <!-- SUB CATEGORIES -->

                        <li>

                            <a class="dropdown-item"
                               href="/erp_system/modules/item/item_subcategory/subcategory.php">

                                Sub Categories

                            </a>

                        </li>

                    </ul>

                </li>

                <!-- REPORTS DROPDOWN -->

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown">

                        Reports

                    </a>

                    <ul class="dropdown-menu">

                        <!-- INVOICE REPORT -->

                        <li>

                            <a class="dropdown-item"
                               href="/erp_system/modules/reports/invoice_report.php">

                                Invoice Report

                            </a>

                        </li>

                        <!-- INVOICE ITEM REPORT -->

                        <li>

                            <a class="dropdown-item"
                               href="/erp_system/modules/reports/invoice_item_report.php">

                                Invoice Item Report

                            </a>

                        </li>

                        <!-- ITEM REPORT -->

                        <li>

                            <a class="dropdown-item"
                               href="/erp_system/modules/reports/item_report.php">

                                Item Report

                            </a>

                        </li>

                    </ul>

                </li>

            </ul>

        </div>

    </div>

</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>