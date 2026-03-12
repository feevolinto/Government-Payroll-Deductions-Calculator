<!-- INTO, FEEVOL S.
1-BSCS
CMSC 126 - LABORATORY 5 -->

<!DOCTYPE HTML>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Deductify</title>
        <style> 
        /* styles for the html */
            :root {
                --navy:        #000c25;
                --blue:        #1a56a0;
                --blue-light:  #2d7dd2;
                --accent:      #e8a020;
                --red:         #c0392b;
                --green:       #1a7a4a;
                --bg:          #eef2f7;
                --card-bg:     #ffffff;
                --border:      #dae2ed;
                --text:        #1a2535;
                --muted:       #6b7a90;
                --label-bg:    #f3f7fc;
            }

            /* ---- Reset ---- */
            *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

            /* ---- Base ---- */
            body {
                font-family: 'Poppins', sans-serif;
                background: var(--bg);
                color: var(--text);
                min-height: 100vh;
                padding: 2.5rem 1.25rem 4rem;
            }

            /* ---- Page wrapper ---- */
            .page { max-width: 1020px; margin: 0 auto; }

            /* ---- Top Banner ---- */
            .banner {
                background: var(--navy);
                border-radius: 14px 14px 0 0;
                padding: 1.8rem 2.5rem;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
            }
            .banner-text h1 {
                font-size: 1.25rem;
                font-weight: 700;
                color: #fff;
                letter-spacing: -0.01em;
            }
            .banner-text p {
                font-size: 0.72rem;
                font-weight: 400;
                color: rgba(255,255,255,0.45);
                margin-top: 0.2rem;
                letter-spacing: 0.06em;
                text-transform: uppercase;
            }
            .banner-badge {
                background: var(--accent);
                color: var(--navy);
                font-size: 0.68rem;
                font-weight: 700;
                padding: 0.3rem 0.9rem;
                border-radius: 20px;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                white-space: nowrap;
            }

            /* ---- Input Section ---- */
            .input-section {
                background: var(--card-bg);
                border: 1px solid var(--border);
                border-top: none;
                padding: 1.8rem 2.5rem;
            }

            .input-row {
                display: flex;
                align-items: flex-end;
                gap: 1rem;
                flex-wrap: wrap;
            }
            .input-group { flex: 1; min-width: 220px; }
            .input-group label {
                display: block;
                font-size: 0.72rem;
                font-weight: 600;
                color: var(--muted);
                text-transform: uppercase;
                letter-spacing: 0.07em;
                margin-bottom: 0.5rem;
            }
            .input-wrapper { position: relative; }
            .input-wrapper span {
                position: absolute;
                left: 1rem;
                top: 50%;
                transform: translateY(-50%);
                font-size: 1rem;
                font-weight: 600;
                color: var(--blue);
            }
            .input-wrapper input[type="number"] {
                width: 100%;
                padding: 0.75rem 1rem 0.75rem 2.2rem;
                border: 1.5px solid var(--border);
                border-radius: 8px;
                font-family: 'Poppins', sans-serif;
                font-size: 1rem;
                font-weight: 500;
                color: var(--text);
                background: var(--label-bg);
                transition: border-color 0.2s, box-shadow 0.2s;
            }
            .input-wrapper input[type="number"]:focus {
                outline: none;
                border-color: var(--blue-light);
                background: #fff;
                box-shadow: 0 0 0 3px rgba(45,125,210,0.12);
            }
            .btn-compute {
                background: var(--blue);
                color: #fff;
                font-family: 'Poppins', sans-serif;
                font-size: 0.85rem;
                font-weight: 600;
                padding: 0.78rem 2rem;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                letter-spacing: 0.03em;
                transition: background 0.2s, transform 0.1s;
                white-space: nowrap;
            }
            .btn-compute:hover  { background: var(--navy); }
            .btn-compute:active { transform: scale(0.98); }

            /* ---- Error ---- */
            .error-box {
                margin-top: 1.2rem;
                background: #fdf2f2;
                border: 1px solid #f0bcbc;
                color: var(--red);
                padding: 0.75rem 1rem;
                border-radius: 8px;
                font-size: 0.82rem;
                font-weight: 500;
            }

            /* ---- Results Wrapper ---- */
            .results-wrapper {
                border: 1px solid var(--border);
                border-top: none;
                background: var(--bg);
                padding: 1.8rem 2rem 2rem;
            }

            /* ---- Section Label ---- */
            .section-label {
                font-size: 0.65rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.12em;
                color: var(--muted);
                margin-bottom: 0.8rem;
                padding-left: 0.1rem;
            }

            /* ---- Card Grids ---- */
            .card-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 1rem;
                margin-bottom: 1rem;
            }
            .card-grid-2 {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
                margin-bottom: 1rem;
            }

            /* ---- Computation Card ---- */
            .comp-card {
                background: var(--card-bg);
                border: 1px solid var(--border);
                border-radius: 12px;
                overflow: hidden;
                display: flex;
                flex-direction: column;
            }
            .comp-card-header {
                padding: 0.8rem 1.2rem;
                border-bottom: 1px solid var(--border);
                background: var(--label-bg);
            }
            .comp-card-header h3 {
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.09em;
                color: var(--blue);
            }
            .comp-card-body {
                padding: 0.4rem 0;
                flex: 1;
            }

            /* ---- Row inside card ---- */
            .row-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.48rem 1.2rem;
                gap: 0.8rem;
            }
            .row-item:nth-child(even) { background: var(--label-bg); }
            .row-item .row-label {
                font-size: 0.75rem;
                font-weight: 400;
                color: var(--muted);
                line-height: 1.35;
            }
            .row-item .row-value {
                font-size: 0.8rem;
                font-weight: 600;
                color: var(--text);
                white-space: nowrap;
                font-variant-numeric: tabular-nums;
            }

            /* ---- Value color modifiers ---- */
            .val-deduct { color: var(--red) !important; }
            .val-green  { color: var(--green) !important; }

            /* ---- Divider ---- */
            .row-divider {
                border: none;
                border-top: 1px dashed var(--border);
                margin: 0.25rem 1.2rem;
            }

            /* ---- Total footer row on card ---- */
            .row-total-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.7rem 1.2rem;
                background: var(--navy);
                gap: 1rem;
                margin-top: auto;
            }
            .row-total-item .row-label {
                font-size: 0.7rem;
                font-weight: 600;
                color: rgba(255,255,255,0.6);
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }
            .row-total-item .row-value {
                font-size: 0.88rem;
                font-weight: 700;
                color: #fff;
                white-space: nowrap;
                font-variant-numeric: tabular-nums;
            }
            .row-total-item.green-total  { background: var(--green); }
            .row-total-item.red-total    { background: var(--red); }
            .row-total-item.accent-total { background: var(--accent); }
            .row-total-item.accent-total .row-label,
            .row-total-item.accent-total .row-value { color: var(--navy); }

            /* ---- Summary Card ---- */
            .summary-card {
                background: var(--navy);
                border-radius: 12px;
                overflow: hidden;
                margin-top: 0;
            }
            .summary-card-header {
                padding: 1rem 1.5rem;
                border-bottom: 1px solid rgba(255,255,255,0.08);
            }
            .summary-card-header h3 {
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                color: rgba(255,255,255,0.45);
            }
            .summary-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
            }
            .summary-item {
                padding: 1.2rem 1.5rem;
                border-right: 1px solid rgba(255,255,255,0.07);
                border-bottom: 1px solid rgba(255,255,255,0.07);
            }
            .summary-item:nth-child(4n) { border-right: none; }
            .summary-item .s-label {
                font-size: 0.65rem;
                font-weight: 500;
                color: rgba(255,255,255,0.4);
                text-transform: uppercase;
                letter-spacing: 0.08em;
                margin-bottom: 0.45rem;
            }
            .summary-item .s-value {
                font-size: 0.98rem;
                font-weight: 700;
                color: #fff;
                font-variant-numeric: tabular-nums;
            }
            .summary-item .s-value.accent { color: var(--accent); }
            .summary-item .s-value.red    { color: #f08080; }
            .summary-item .s-value.green  { color: #6ee7a8; }

            /* ---- Page Footer ---- */
            .page-footer {
                text-align: center;
                margin-top: 2rem;
                font-size: 0.7rem;
                color: var(--muted);
                letter-spacing: 0.04em;
            }

            /* ---- Responsive ---- */
            @media (max-width: 780px) {
                .card-grid   { grid-template-columns: 1fr; }
                .card-grid-2 { grid-template-columns: 1fr; }
                .summary-grid { grid-template-columns: repeat(2, 1fr); }
                .summary-item:nth-child(4n) { border-right: 1px solid rgba(255,255,255,0.07); }
                .summary-item:nth-child(2n) { border-right: none; }
                .banner { flex-direction: column; align-items: flex-start; }
            }
            @media (max-width: 480px) {
                .summary-grid { grid-template-columns: 1fr; }
                .summary-item { border-right: none !important; }
                .input-row { flex-direction: column; }
                .btn-compute { width: 100%; }
                body { padding: 1rem 0.75rem 3rem; }
                .input-section,
                .results-wrapper { padding-left: 1rem; padding-right: 1rem; }
                .banner { padding: 1.4rem 1rem; }
            }
        </style>
    </head>
    <?php
    // PHP MAIN FUNCTIONS

    // This function computes for the GSIS Monthly Deduction for Monthly Salary
    function computeGSIS ($salary){
        return $salary * 0.09;
    }

    // This function computes for the Pag-IBIG Monthly Deduction for Monthly Salary
    function computePagIBIG ($salary){
        $deduction = $salary * 0.02; //Solves for the 2% of the monthly salary
        return min($deduction, 100); // This parameter provide a fixed deduction of 100, given that Pag-Ibig deductions must only be 100 per month.
    }

    // This function computes for the PhilHealth Monthly Deduction for Monthly Salary
    function computePhilHealth ($salary){
        $salaryBase = max(10000, min($salary, 100000)); //This allows the computation for salaries below 10,000 to have 10,000 as the base salary for deduction of 2.5%
        return $salaryBase * 0.025;
    }

    // This functiosn computes for Taxable bonus wherein salaries below 90,000 are not taxed, and when exceeded, excess beyond that are taxed
    function computeTaxableBonus($totalBonus) {
        if ($totalBonus <= 90000) {
            return 0; // If total bonus is below 90,000, it shows bonus is not taxable
        } else {
            return $totalBonus - 90000; //computes for taxable bonus if salary exceeded 90,000
        }
    }

    //Train Law Function: This computes for the Income Tax for a certain salary given the Annual Taxable income which is solved by gross annual income, then added the bonus, then deducted the annual deductions which are (GSIS, PAGIBIG, AND PHILHEALTH) of a person.
    function computeIncomeTax ($AnnualTaxableIncome){
        if ($AnnualTaxableIncome <= 250000){ //Bracket 1, Salaries below 250,000
            return 0;
        } elseif ($AnnualTaxableIncome <= 400000){ //Bracket 2, Annual Taxable income below 400,000
            return ($AnnualTaxableIncome - 250000) * 0.15;
        } elseif ($AnnualTaxableIncome <= 800000){ //Bracket 3, Annual Taxable income below 800,000
            return 22500 + ($AnnualTaxableIncome - 400000) * 0.2;
        } elseif ($AnnualTaxableIncome <= 2000000){ //Bracket 3, Annual Taxable income below 2,000,000
            return 102500 + ($AnnualTaxableIncome - 800000) * 0.25;
        } elseif ($AnnualTaxableIncome <= 8000000){ //Bracket 4, Annual Taxable income below 8,000,000
            return 402500 + ($AnnualTaxableIncome - 2000000) * 0.3;
        } elseif ($AnnualTaxableIncome > 8000000){ //Bracket 5, Annual Taxable income Beyond 8,000,000
            return 2202500 + ($AnnualTaxableIncome - 8000000) * 0.5;
        }
    }

    //Fucntion that allows all displays to be formatted in peso or have a peso sign before the digits
    function formatPeso($amount) {
        return '&#8369;' . number_format($amount, 2); // ₱ symbol + formatted number
    }

    $result = null;   // Holds all computed values
    $error  = null;   // Holds any validation error message

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Retrieve and sanitize the salary input from the form
        $inputSalary = trim($_POST['salary'] ?? '');

        // --- INPUT VALIDATION ---
        if ($inputSalary === '' || !is_numeric($inputSalary)) {
            // Input is empty or not a valid number
            $error = 'Please enter a valid numeric monthly salary.';
        } elseif ((float)$inputSalary <= 0) {
            // Salary must be a positive number
            $error = 'Monthly salary must be a positive value.';
        } else { //If input is valid, then inputted salary value is then computed for each of the being asked values to solve for the income of a person.
            // Convert validated input to float for computation
            $monthlySalary = (float)$inputSalary;

            // First computations: computes for GSIS, PAGIBIG, AND PHILHEALTH Monthly deduction
            $gsis       = computeGSIS($monthlySalary);       // GSIS = 9% of salary
            $pagibig    = computePagIBIG($monthlySalary);    // Pag-IBIG = 2%, max PHP 100
            $philhealth = computePhilHealth($monthlySalary); // PhilHealth = 2.5% of fixed base

            // fucntion to Total monthly deductions
            $totalMonthlyDeductions = $gsis + $pagibig + $philhealth;

            // fucntion that computes for the monthly salary and monthly deduction which results for the monthly takehome amount for a person.
            $monthlyTakeHome = $monthlySalary - $totalMonthlyDeductions;

            // function computes our computed values to its annual form.
            $annualSalary       = $monthlySalary * 12; // Annual gross salary (12 months)
            $annualGSIS         = $gsis * 12;           // Total GSIS for the year
            $annualPagIBIG      = $pagibig * 12;        // Total Pag-IBIG for the year
            $annualPhilHealth   = $philhealth * 12;     // Total PhilHealth for the year
            $totalAnnualDeductions = $annualGSIS + $annualPagIBIG + $annualPhilHealth;

            // fucntion that computes for the bonuses 
            $thirteenthMonth = $monthlySalary;            // 13th month pay = 1 month salary
            $bonus           = $monthlySalary;            // Mid-year/year-end bonus = 1 month salary
            $totalBonus      = $thirteenthMonth + $bonus; // Total bonuses

            // values that go through here will compute for the Taxable Bonus 
            $taxableBonusPortion = computeTaxableBonus($totalBonus); // Excess over PHP 90,000

            // fucntiont to set annual salary as Gross Annual Income 
            // sets annual income as the annual salary
            $grossAnnualIncome = $annualSalary;

            // computes for Net Taxable Income ---
            // NTI = Gross Annual Income + Taxable Bonus Portion − Total Annual Deductions
            $netTaxableIncome = $grossAnnualIncome + $taxableBonusPortion - $totalAnnualDeductions;

            // after all of the values are solved, this function will compute for the income tax for a certain salary and show which bracket are they encapsulated
            $incomeTax = computeIncomeTax($netTaxableIncome);

            // encapsulate all computed values into an associative array for display
            $result = [
                'monthlySalary'          => $monthlySalary,
                'gsis'                   => $gsis,
                'pagibig'                => $pagibig,
                'philhealth'             => $philhealth,
                'totalMonthlyDeductions' => $totalMonthlyDeductions,
                'monthlyTakeHome'        => $monthlyTakeHome,
                'annualSalary'           => $annualSalary,
                'annualGSIS'             => $annualGSIS,
                'annualPagIBIG'          => $annualPagIBIG,
                'annualPhilHealth'       => $annualPhilHealth,
                'totalAnnualDeductions'  => $totalAnnualDeductions,
                'thirteenthMonth'        => $thirteenthMonth,
                'bonus'                  => $bonus,
                'totalBonus'             => $totalBonus,
                'taxableBonusPortion'    => $taxableBonusPortion,
                'grossAnnualIncome'      => $grossAnnualIncome,
                'netTaxableIncome'       => $netTaxableIncome,
                'incomeTax'              => $incomeTax,
            ];
        }
    }

    ?>
    <body>
        <div class="page">

            <!-- HEADER BANNER  -->
            <div class="banner">
                <div class="banner-text">
                    <h1>Deductify: Government Payroll Deductions Calculator</h1>
                    <p>Instantly calculate your government payroll deductions with clarity.</p>
                </div>
                <div class="banner-badge">TRAIN Law</div>
            </div>

            <!-- INPUT SECTION FOR SALARY -->
            <div class="input-section">
                <form method="POST" action="">
                    <div class="input-row">
                        <div class="input-group">
                            <label for="salary">Monthly Gross Salary</label>
                            <div class="input-wrapper">
                                <span>&#8369;</span>
                                <input
                                    type="number"
                                    id="salary"
                                    name="salary"
                                    min="1"
                                    step="0.01"
                                    placeholder="e.g. 30000"
                                    value="<?= htmlspecialchars($_POST['salary'] ?? '') ?>"
                                    required
                                />
                            </div>
                        </div>
                        <button type="submit" class="btn-compute">Compute Salary</button>
                    </div>
                </form>

                <?php if ($error): ?>
                    <div class="error-box"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
            </div>

            <!-- RESULTS of all xcomputed vaalues -->
            <?php if ($result): ?>
            <div class="results-wrapper">

                <!-- ROW 1: Three cards -->
                <div class="section-label">Monthly &amp; Annual Breakdown</div>
                <div class="card-grid">

                    <!-- Card 1: Monthly Deductions -->
                    <div class="comp-card">
                        <div class="comp-card-header"><h3>Monthly Deductions</h3></div>
                        <div class="comp-card-body">
                            <div class="row-item">
                                <span class="row-label">Gross Monthly Salary</span>
                                <span class="row-value"><?= formatPeso($result['monthlySalary']) ?></span>
                            </div>
                            <hr class="row-divider" />
                            <div class="row-item">
                                <span class="row-label">GSIS (9%)</span>
                                <span class="row-value val-deduct">&minus; <?= formatPeso($result['gsis']) ?></span>
                            </div>
                            <div class="row-item">
                                <span class="row-label">Pag-IBIG (2%, max &#8369;100)</span>
                                <span class="row-value val-deduct">&minus; <?= formatPeso($result['pagibig']) ?></span>
                            </div>
                            <div class="row-item">
                                <span class="row-label">PhilHealth (2.5%)</span>
                                <span class="row-value val-deduct">&minus; <?= formatPeso($result['philhealth']) ?></span>
                            </div>
                            <hr class="row-divider" />
                            <div class="row-item">
                                <span class="row-label">Total Monthly Deductions</span>
                                <span class="row-value val-deduct"><?= formatPeso($result['totalMonthlyDeductions']) ?></span>
                            </div>
                        </div>
                        <div class="row-total-item green-total">
                            <span class="row-label">Monthly Take-Home Pay</span>
                            <span class="row-value"><?= formatPeso($result['monthlyTakeHome']) ?></span>
                        </div>
                    </div>

                    <!-- Card to show Annual Deductions -->
                    <div class="comp-card">
                        <div class="comp-card-header"><h3>Annual Deductions</h3></div>
                        <div class="comp-card-body">
                            <div class="row-item">
                                <span class="row-label">Annual Salary (x 12)</span>
                                <span class="row-value"><?= formatPeso($result['annualSalary']) ?></span>
                            </div>
                            <hr class="row-divider" />
                            <div class="row-item">
                                <span class="row-label">Annual GSIS</span>
                                <span class="row-value val-deduct"><?= formatPeso($result['annualGSIS']) ?></span>
                            </div>
                            <div class="row-item">
                                <span class="row-label">Annual Pag-IBIG</span>
                                <span class="row-value val-deduct"><?= formatPeso($result['annualPagIBIG']) ?></span>
                            </div>
                            <div class="row-item">
                                <span class="row-label">Annual PhilHealth</span>
                                <span class="row-value val-deduct"><?= formatPeso($result['annualPhilHealth']) ?></span>
                            </div>
                            <hr class="row-divider" />
                            <div class="row-item">
                                <span class="row-label">&nbsp;</span>
                                <span class="row-value">&nbsp;</span>
                            </div>
                        </div>
                        <div class="row-total-item red-total">
                            <span class="row-label">Total Annual Deductions</span>
                            <span class="row-value"><?= formatPeso($result['totalAnnualDeductions']) ?></span>
                        </div>
                    </div>

                    <!-- Card to display Bonuses -->
                    <div class="comp-card">
                        <div class="comp-card-header"><h3>Bonuses</h3></div>
                        <div class="comp-card-body">
                            <div class="row-item">
                                <span class="row-label">13th Month Pay</span>
                                <span class="row-value val-green"><?= formatPeso($result['thirteenthMonth']) ?></span>
                            </div>
                            <div class="row-item">
                                <span class="row-label">Mid-Year / Year-End Bonus</span>
                                <span class="row-value val-green"><?= formatPeso($result['bonus']) ?></span>
                            </div>
                            <hr class="row-divider" />
                            <div class="row-item">
                                <span class="row-label">Total Bonuses</span>
                                <span class="row-value val-green"><?= formatPeso($result['totalBonus']) ?></span>
                            </div>
                            <div class="row-item">
                                <span class="row-label">Tax-Exempt Threshold</span>
                                <span class="row-value">&#8369;90,000.00</span>
                            </div>
                            <div class="row-item">
                                <span class="row-label">Taxable Bonus Portion</span>
                                <span class="row-value val-deduct"><?= formatPeso($result['taxableBonusPortion']) ?></span>
                            </div>
                        </div>
                        <div class="row-total-item accent-total">
                            <span class="row-label">Taxable Bonus Income</span>
                            <span class="row-value"><?= formatPeso($result['taxableBonusPortion']) ?></span>
                        </div>
                    </div>

                </div>

                <!-- encapsulated in one section or div to show 2 cards in 1 row -->
                <div class="section-label">Tax Computation</div>
                <div class="card-grid-2">

                    <!-- Card to display Net Taxable Income -->
                    <div class="comp-card">
                        <div class="comp-card-header"><h3>Annual Taxable Income</h3></div>
                        <div class="comp-card-body">
                            <div class="row-item">
                                <span class="row-label">Gross Annual Income</span>
                                <span class="row-value"><?= formatPeso($result['grossAnnualIncome']) ?></span>
                            </div>
                            <div class="row-item">
                                <span class="row-label">+ Taxable Bonus Portion</span>
                                <span class="row-value"><?= formatPeso($result['taxableBonusPortion']) ?></span>
                            </div>
                            <div class="row-item">
                                <span class="row-label">&minus; Total Annual Deductions</span>
                                <span class="row-value val-deduct"><?= formatPeso($result['totalAnnualDeductions']) ?></span>
                            </div>
                        </div>
                        <div class="row-total-item">
                            <span class="row-label">Net Taxable Income (NTI)</span>
                            <span class="row-value"><?= formatPeso($result['netTaxableIncome']) ?></span>
                        </div>
                    </div>

                    <!-- Card to display Income Tax -->
                    <div class="comp-card">
                        <div class="comp-card-header"><h3>Income Tax (TRAIN Law)</h3></div>
                        <div class="comp-card-body">
                            <div class="row-item">
                                <span class="row-label">Annual Taxable Income</span>
                                <span class="row-value"><?= formatPeso($result['netTaxableIncome']) ?></span>
                            </div>
                            <div class="row-item">
                                <span class="row-label">Applicable Tax Bracket</span>
                                <span class="row-value">
                                    <?php
                                    $nti = $result['netTaxableIncome'];
                                    if ($nti <= 250000)      echo 'Bracket 1 &mdash; 0%';
                                    elseif ($nti <= 400000)  echo 'Bracket 2 &mdash; 15%';
                                    elseif ($nti <= 800000)  echo 'Bracket 3 &mdash; 20%';
                                    elseif ($nti <= 2000000) echo 'Bracket 4 &mdash; 25%';
                                    elseif ($nti <= 8000000) echo 'Bracket 5 &mdash; 30%';
                                    else                     echo 'Bracket 6 &mdash; 35%';
                                    ?>
                                </span>
                            </div>
                            <div class="row-item">
                                <span class="row-label">&nbsp;</span>
                                <span class="row-value">&nbsp;</span>
                            </div>
                        </div>
                        <div class="row-total-item red-total">
                            <span class="row-label">Income Tax Payable</span>
                            <span class="row-value"><?= formatPeso($result['incomeTax']) ?></span>
                        </div>
                    </div>

                </div>

                <!-- Card to display all the compuatation summary -->
                <div class="section-label">Summary</div>
                <div class="summary-card">
                    <div class="summary-card-header">
                        <h3>Payroll Summary &mdash; Monthly Salary: <?= formatPeso($result['monthlySalary']) ?></h3>
                    </div>
                    <div class="summary-grid">
                        <div class="summary-item">
                            <div class="s-label">Monthly Take-Home</div>
                            <div class="s-value green"><?= formatPeso($result['monthlyTakeHome']) ?></div>
                        </div>
                        <div class="summary-item">
                            <div class="s-label">Annual Salary</div>
                            <div class="s-value"><?= formatPeso($result['annualSalary']) ?></div>
                        </div>
                        <div class="summary-item">
                            <div class="s-label">Total Annual Deductions</div>
                            <div class="s-value red"><?= formatPeso($result['totalAnnualDeductions']) ?></div>
                        </div>
                        <div class="summary-item">
                            <div class="s-label">Total Bonuses</div>
                            <div class="s-value accent"><?= formatPeso($result['totalBonus']) ?></div>
                        </div>
                        <div class="summary-item">
                            <div class="s-label">Gross Annual Income</div>
                            <div class="s-value"><?= formatPeso($result['grossAnnualIncome']) ?></div>
                        </div>
                        <div class="summary-item">
                            <div class="s-label">Net Taxable Income</div>
                            <div class="s-value"><?= formatPeso($result['netTaxableIncome']) ?></div>
                        </div>
                        <div class="summary-item">
                            <div class="s-label">Taxable Bonus Portion</div>
                            <div class="s-value accent"><?= formatPeso($result['taxableBonusPortion']) ?></div>
                        </div>
                        <div class="summary-item">
                            <div class="s-label">Income Tax Payable</div>
                            <div class="s-value red"><?= formatPeso($result['incomeTax']) ?></div>
                        </div>
                    </div>
                </div>

            </div>
            <?php endif; ?>

            <div class="page-footer">
                All right reserved 2026 &bull; Feevol Into 
            </div>

        </div>
    </body>
</html>