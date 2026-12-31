<?php
if (!defined('ABSPATH')) exit;
if (!current_user_can('manage_options')) die('You are not authorized to proceed.');

$rows_per_page = 50;

$page = isset($_POST['eotpa_page']) ? max(1, intval($_POST['eotpa_page'])) : 1;
$search = isset($_POST['eotpa_search']) ? sanitize_text_field($_POST['eotpa_search']) : '';
$sort = isset($_POST['eotpa_sort']) ? sanitize_text_field($_POST['eotpa_sort']) : 'time';
$order = isset($_POST['eotpa_order']) ? sanitize_text_field($_POST['eotpa_order']) : 'desc';

function eotpa_col_index($col)
{
    switch ($col)
    {
        case 'action':
            return 1;
        case 'rcode':
            return 2;
        case 'status':
            return 3;
        case 'email':
            return 4;
        case 'response':
            return 5;

        default:
            return 0;
    }
}

?>
<style>

	.notice{
		display:none;
	}

	.table-container{
		overflow-y:auto;
		border:1px solid #ccc;
		width:97%;
		max-height:600px;
	}

	table{
		width:100%;
		border-collapse:collapse;
	}

	thead th{
		position:sticky;
		top:0;
		background:#f7f7f7;
		z-index:10;
		cursor:pointer;
	}

	th,td{
		padding:4px;
		border:1px solid #ddd;
		font-size:12px;
	}
	
	td a{
		text-decoration:none;
	}

	.pagination{
		margin-top:10px;
		text-align:center;
	}

	button{
		padding:3px 8px;
		margin:2px;
		cursor:pointer;
	}

	.searchbox{
		margin:10px;
	}

	.eotpa_link{
		color:#2271b1;
		cursor:pointer;
		text-decoration:none;
		border:none;
		background:none;
		padding:0;
		font-size:12px;
	}
	
	.eotpa-rcode-section{width:98%;margin:30px auto;font-family:inherit;color:#263445}
	.eotpa-rcode-heading{margin:0 0 8px;font-size:24px;font-weight:700}
	.eotpa-rcode-intro{margin:0 0 18px;color:#5c6777;font-size:14px;line-height:1.6}
	.eotpa-rcode-wrap{width:100%;overflow-x:auto;border:1px solid #dbe2ea;border-radius:10px;background:#fff;box-shadow:0 3px 12px rgba(20,40,70,.06)}
	.eotpa-rcode-table{width:100%;min-width:620px;border-collapse:separate;border-spacing:0;font-size:13px;line-height:1.55}
	.eotpa-rcode-table thead th{position:sticky;top:0;padding:13px 15px;background:#263b53;color:#fff;text-align:left;font-size:12px;font-weight:700;letter-spacing:.4px;text-transform:uppercase;z-index:1}
	.eotpa-rcode-table tbody td{padding:12px 15px;border-bottom:1px solid #e9edf2;vertical-align:top}
	.eotpa-rcode-table tbody tr:last-child td{border-bottom:0}
	.eotpa-rcode-table tbody tr:hover{filter:brightness(.975)}
	.eotpa-rcode-table tbody tr:target{outline:3px solid #f0a526;outline-offset:-3px;scroll-margin-top:20px}
	.eotpa-rcode-table .eotpa-rcode-number{width:95px;white-space:nowrap;font-weight:700}
	.eotpa-rcode-table .eotpa-rcode-number a{display:inline-block;padding:4px 8px;border:1px solid #d8e1ed;border-radius:5px;background:#fff;color:#245da8;text-decoration:none;font-family:monospace;font-size:13px}
	.eotpa-rcode-table .eotpa-rcode-number a:hover{background:#245da8;color:#fff;border-color:#245da8}
	.eotpa-rcode-table .eotpa-rcode-category{width:190px;font-weight:600}
	.eotpa-rcode-tag{display:inline-block;padding:4px 8px;border-radius:5px;font-size:11px;line-height:1.4;font-weight:700;white-space:nowrap}
	.eotpa-rcode-security{background:#ffebeb;color:#a52323}
	.eotpa-rcode-failure{background:#fff0df;color:#99500b}
	.eotpa-rcode-success{background:#e5f7eb;color:#176c3b}
	.eotpa-rcode-limit{background:#fff6d8;color:#866000}
	.eotpa-rcode-validation{background:#e8f1ff;color:#24549a}
	.eotpa-rcode-lifecycle{background:#f0eaff;color:#6841a5}
	.eotpa-rcode-config{background:#e2f5f7;color:#126772}
	.eotpa-rcode-rare{background:#ffe8f1;color:#9c2856}
	.eotpa-rcode-table tbody tr.eotpa-row-security{background:#fff8f8}
	.eotpa-rcode-table tbody tr.eotpa-row-failure{background:#fffaf4}
	.eotpa-rcode-table tbody tr.eotpa-row-success{background:#f5fcf7}
	.eotpa-rcode-table tbody tr.eotpa-row-limit{background:#fffdf3}
	.eotpa-rcode-table tbody tr.eotpa-row-validation{background:#f7faff}
	.eotpa-rcode-table tbody tr.eotpa-row-lifecycle{background:#faf8ff}
	.eotpa-rcode-table tbody tr.eotpa-row-config{background:#f4fbfc}
	.eotpa-rcode-table tbody tr.eotpa-row-rare{background:#fff7fa}
	.eotpa-rcode-legend{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 14px}
	@media(max-width:600px){
	.eotpa-rcode-heading{font-size:21px}
	.eotpa-rcode-table{font-size:12px}
	.eotpa-rcode-table thead th,.eotpa-rcode-table tbody td{padding:10px}
	}
	
</style>

<?php
$otplogedpostid = emailotpauthn_settingsdetails("emailotpauthn_otplogedpostid");

if ($otplogedpostid > 0){
    $metavals = get_post_meta($otplogedpostid);
    if (count($metavals) > 0){
        $rows = [];
        foreach ($metavals as $metaval){
            $metarry = explode("::splitter::", $metaval[0]);
            for ($i = 0;$i < 6;$i++){
                if (!isset($metarry[$i])) $metarry[$i] = 'Empty';
            }
            $rows[] = $metarry;
        }
        if (!empty($search)){
            $tmp = [];
            foreach ($rows as $r){
                foreach ($r as $c){
                    if (stripos($c, $search) !== false){
                        $tmp[] = $r;
                        break;
                    }
                }
            }
            $rows = $tmp;
        }

        usort($rows, function ($a, $b) use ($sort, $order)
        {
            $i = eotpa_col_index($sort);
            if ($order == 'asc') return strcmp($a[$i], $b[$i]);
            return strcmp($b[$i], $a[$i]);
        });

        $total = count($rows);
        $total_pages = max(1, ceil($total / $rows_per_page));
        if ($page > $total_pages) $page = $total_pages;
        $offset = ($page - 1) * $rows_per_page;
        $rows = array_slice($rows, $offset, $rows_per_page);

        echo '<div align="center"><h3 style="color:#990000;margin-top:10px;">OTP Activity Log</h3></div>';
        echo '<div style="display:block;width:97%;">';
        echo '<div style="display:inline-block;float:left;font-size:12px;margin: 15 0 0 15;">';
        echo 'Showing ' . ($offset + 1) . ' - ' . min($offset + $rows_per_page, $total) . ' of ' . $total . ' records';
        echo '</div>';
        echo '<div style="display:inline-block;float:right;">';
        echo '<form method="post" class="searchbox">';
        echo '<input type="text" name="eotpa_search" value="' . esc_attr($search) . '" placeholder="Search logs">';
        echo '<input type="hidden" name="eotpa_sort" value="' . esc_attr($sort) . '">';
        echo '<input type="hidden" name="eotpa_order" value="' . esc_attr($order) . '">';
        echo '<input type="hidden" name="eotpa_page" value="1">';
        echo '<button type="submit">Search</button>';
        echo '</form>';
        echo '</div>';
        echo '</div>';

        function emailotpauthn_sort_btn($label, $col, $sort, $order, $search, $page)
        {
            $neworder = 'asc';
            if ($sort == $col && $order == 'asc') $neworder = 'desc';
            echo '<form method="post" style="display:inline;">';
            echo '<input type="hidden" name="eotpa_sort" value="' . $col . '">';
            echo '<input type="hidden" name="eotpa_order" value="' . $neworder . '">';
            echo '<input type="hidden" name="eotpa_search" value="' . esc_attr($search) . '">';
            echo '<input type="hidden" name="eotpa_page" value="' . $page . '">';
            echo '<a class="eotpa_link" onclick="this.closest(\'form\').submit();">' . $label . '</a>';
            echo '</form>';
        }

        echo '<div class="table-container">';
        echo '<table>';
        echo '<thead><tr>';
        echo '<th>';
        emailotpauthn_sort_btn('Time', 'time', $sort, $order, $search, $page);
        echo '</th>';
        echo '<th>';
        emailotpauthn_sort_btn('Action', 'action', $sort, $order, $search, $page);
        echo '</th>';
        echo '<th>';
        emailotpauthn_sort_btn('R.Code', 'rcode', $sort, $order, $search, $page);
        echo '</th>';
        echo '<th>';
        emailotpauthn_sort_btn('Status', 'status', $sort, $order, $search, $page);
        echo '</th>';
        echo '<th>';
        emailotpauthn_sort_btn('Email', 'email', $sort, $order, $search, $page);
        echo '</th>';
        echo '<th>';
        emailotpauthn_sort_btn('Response', 'response', $sort, $order, $search, $page);
        echo '</th>';
        echo '</tr></thead><tbody>';

        foreach ($rows as $r){
            echo '<tr>';
            echo '<td>' . esc_html($r[0]) . '</td>';
            echo '<td>' . esc_html($r[1]) . '</td>';
			$eotpa_rcode = is_numeric($r[2]) ? (int) $r[2] : 0;
			echo '<td align="center"><a href="#rcode-' . esc_attr(sprintf('%03d', $eotpa_rcode)) . '">' . esc_attr(sprintf('%03d', $eotpa_rcode)) . '</a></td>';
            echo '<td align="center">' . esc_html($r[3]) . '</td>';
            echo '<td>' . esc_html($r[4]) . '</td>';
            echo '<td>' . esc_html($r[5]) . '</td>';
            echo '</tr>';
        }
        echo '</tbody></table></div>';

        echo '<div class="pagination">';
        if ($page > 1){
            echo '<form method="post" style="display:inline;">';
            echo '<input type="hidden" name="eotpa_page" value="' . ($page - 1) . '">';
            echo '<input type="hidden" name="eotpa_search" value="' . esc_attr($search) . '">';
            echo '<input type="hidden" name="eotpa_sort" value="' . esc_attr($sort) . '">';
            echo '<input type="hidden" name="eotpa_order" value="' . esc_attr($order) . '">';
            echo '<button>Prev</button>';
            echo '</form>';
        }

        echo " Page " . $page . " of " . $total_pages . " ";
        if ($page < $total_pages){
            echo '<form method="post" style="display:inline;">';
            echo '<input type="hidden" name="eotpa_page" value="' . ($page + 1) . '">';
            echo '<input type="hidden" name="eotpa_search" value="' . esc_attr($search) . '">';
            echo '<input type="hidden" name="eotpa_sort" value="' . esc_attr($sort) . '">';
            echo '<input type="hidden" name="eotpa_order" value="' . esc_attr($order) . '">';
            echo '<button>Next</button>';
            echo '</form>';
        }
        echo '</div>';
    } else {
        echo '<br><br><div align="center"><h2 style="color:#990000">OTP Activity Log</h2><h3>No Log Available</h3></div>';
    }
} else {
    echo '<br><br><div align="center"><h2 style="color:#990000">OTP Activity Log</h2><h3>No Log Available</h3></div>';
}

?>
<br><br><hr>
<section class="eotpa-rcode-section" id="eotpa-response-code-details">
<h2 class="eotpa-rcode-heading">Response Code Details</h2>
<p class="eotpa-rcode-intro">Use this reference to identify the meaning of each R.Code recorded in the OTP Activity Log. Click an R.Code in the log to jump to its corresponding definition.</p>

<div class="eotpa-rcode-wrap">
<table class="eotpa-rcode-table">
<thead>
<tr>
<th>R.Code</th>
<th>Category</th>
<th>Details / Remarks</th>
</tr>
</thead>
<tbody>
<tr id="rcode-001" class="eotpa-row-security">
<td class="eotpa-rcode-number"><a href="#rcode-001">001</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-security">Security Threat</span></td>
<td>The security field, which must remain blank, contains a value.</td>
</tr>
<tr id="rcode-002" class="eotpa-row-validation">
<td class="eotpa-rcode-number"><a href="#rcode-002">002</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-validation">Input Validation</span></td>
<td>AJAX nonce verification failed due to a missing, invalid, or expired security token.</td>
</tr>
<tr id="rcode-003" class="eotpa-row-failure">
<td class="eotpa-rcode-number"><a href="#rcode-003">003</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-failure">Technical Failure</span></td>
<td>Failed to insert a new OTP post for a guest user.</td>
</tr>
<tr id="rcode-004" class="eotpa-row-validation">
<td class="eotpa-rcode-number"><a href="#rcode-004">004</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-validation">Identity Validation</span></td>
<td>The requested email belongs to an existing registered user but differs from the email address associated with the current logged-in user.</td>
</tr>
<tr id="rcode-005" class="eotpa-row-limit">
<td class="eotpa-rcode-number"><a href="#rcode-005">005</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-limit">Rate Limit Enforcement</span></td>
<td>The OTP request is blocked because the email-sending limit has been reached within the configured time period.</td>
</tr>
<tr id="rcode-006" class="eotpa-row-failure">
<td class="eotpa-rcode-number"><a href="#rcode-006">006</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-failure">Email Delivery Failure</span></td>
<td>A new OTP was generated, but the OTP email could not be sent.</td>
</tr>
<tr id="rcode-007" class="eotpa-row-success">
<td class="eotpa-rcode-number"><a href="#rcode-007">007</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-success">Successful Operation</span></td>
<td>A new OTP was generated and successfully sent by email.</td>
</tr>
<tr id="rcode-008" class="eotpa-row-limit">
<td class="eotpa-rcode-number"><a href="#rcode-008">008</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-limit">Rate Limit Enforcement</span></td>
<td>The logged-in user has exceeded the maximum number of incorrect OTP attempts and has been logged out and redirected to another page.</td>
</tr>
<tr id="rcode-009" class="eotpa-row-limit">
<td class="eotpa-rcode-number"><a href="#rcode-009">009</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-limit">Rate Limit Enforcement</span></td>
<td>The logged-in user has exceeded the maximum number of incorrect OTP attempts, but has neither been logged out nor redirected.</td>
</tr>
<tr id="rcode-010" class="eotpa-row-limit">
<td class="eotpa-rcode-number"><a href="#rcode-010">010</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-limit">Rate Limit Enforcement</span></td>
<td>A logged-out user has exceeded the maximum number of incorrect OTP attempts.</td>
</tr>
<tr id="rcode-011" class="eotpa-row-lifecycle">
<td class="eotpa-rcode-number"><a href="#rcode-011">011</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-lifecycle">OTP Verification State</span></td>
<td>The submitted OTP matches the stored OTP but has expired.</td>
</tr>
<tr id="rcode-012" class="eotpa-row-success">
<td class="eotpa-rcode-number"><a href="#rcode-012">012</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-success">Successful Operation</span></td>
<td>OTP verification was successful for a logged-in user using the <code>verify_user</code> action.</td>
</tr>
<tr id="rcode-013" class="eotpa-row-success">
<td class="eotpa-rcode-number"><a href="#rcode-013">013</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-success">Successful Operation</span></td>
<td>The user successfully logged in after OTP verification.</td>
</tr>
<tr id="rcode-014" class="eotpa-row-security">
<td class="eotpa-rcode-number"><a href="#rcode-014">014</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-security">Security Threat</span></td>
<td>The authentication process was bypassed, allowing execution to continue without a valid action being set by the form.</td>
</tr>
<tr id="rcode-015" class="eotpa-row-lifecycle">
<td class="eotpa-rcode-number"><a href="#rcode-015">015</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-lifecycle">OTP Verification State</span></td>
<td>The submitted OTP does not match, and incorrect attempts remain available.</td>
</tr>
<tr id="rcode-016" class="eotpa-row-validation">
<td class="eotpa-rcode-number"><a href="#rcode-016">016</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-validation">Input Validation</span></td>
<td>A logged-in user submitted a request using a form with an invalid action.</td>
</tr>
<tr id="rcode-017" class="eotpa-row-validation">
<td class="eotpa-rcode-number"><a href="#rcode-017">017</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-validation">Identity Validation</span></td>
<td>The email address already exists in the user database, but the requested action is not permitted for existing users.</td>
</tr>
<tr id="rcode-018" class="eotpa-row-validation">
<td class="eotpa-rcode-number"><a href="#rcode-018">018</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-validation">Identity Validation</span></td>
<td>The email address does not exist in the user database, but the requested action is not permitted for non-existing users.</td>
</tr>
<tr id="rcode-019" class="eotpa-row-lifecycle">
<td class="eotpa-rcode-number"><a href="#rcode-019">019</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-lifecycle">OTP Verification State</span></td>
<td>The OTP does not exist in the database for a non-existing user.</td>
</tr>
<tr id="rcode-020" class="eotpa-row-security">
<td class="eotpa-rcode-number"><a href="#rcode-020">020</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-security">Security Threat</span></td>
<td>The email address associated with the logged-in user does not match the user ID associated with the current request.</td>
</tr>
<tr id="rcode-021" class="eotpa-row-success">
<td class="eotpa-rcode-number"><a href="#rcode-021">021</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-success">Successful Operation</span></td>
<td>The user was successfully registered after OTP verification.</td>
</tr>
<tr id="rcode-022" class="eotpa-row-validation">
<td class="eotpa-rcode-number"><a href="#rcode-022">022</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-validation">Input Validation</span></td>
<td>The submitted email address has an invalid format.</td>
</tr>
<tr id="rcode-023" class="eotpa-row-failure">
<td class="eotpa-rcode-number"><a href="#rcode-023">023</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-failure">Technical Failure</span></td>
<td>User registration failed after OTP verification because <code>wp_insert_user()</code> failed.</td>
</tr>
<tr id="rcode-024" class="eotpa-row-config">
<td class="eotpa-rcode-number"><a href="#rcode-024">024</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-config">Access Policy Restriction</span></td>
<td>The email domain is blocked according to the email panel settings.</td>
</tr>
<tr id="rcode-025" class="eotpa-row-config">
<td class="eotpa-rcode-number"><a href="#rcode-025">025</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-config">Access Policy Restriction</span></td>
<td>The email domain is not included in the allowed list configured in the email panel settings.</td>
</tr>
<tr id="rcode-026" class="eotpa-row-config">
<td class="eotpa-rcode-number"><a href="#rcode-026">026</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-config">Access Policy Restriction</span></td>
<td>The email address is blocked according to the email panel settings.</td>
</tr>
<tr id="rcode-027" class="eotpa-row-security">
<td class="eotpa-rcode-number"><a href="#rcode-027">027</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-security">Security Threat</span></td>
<td>The registration terms were not accepted, but the form was submitted after bypassing client-side JavaScript validation.</td>
</tr>
<tr id="rcode-028" class="eotpa-row-validation">
<td class="eotpa-rcode-number"><a href="#rcode-028">028</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-validation">Identity Validation</span></td>
<td>The requested email address does not belong to an existing registered user, but the OTP request was submitted by a logged-in user.</td>
</tr>
<tr id="rcode-029" class="eotpa-row-lifecycle">
<td class="eotpa-rcode-number"><a href="#rcode-029">029</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-lifecycle">OTP Verification State</span></td>
<td>The OTP does not exist in the database for either an existing or a non-existing user.</td>
</tr>
<tr id="rcode-030" class="eotpa-row-failure">
<td class="eotpa-rcode-number"><a href="#rcode-030">030</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-failure">Technical Failure</span></td>
<td>Failed to insert a post required to store token key data for user or guest approval.</td>
</tr>
<tr id="rcode-031" class="eotpa-row-validation">
<td class="eotpa-rcode-number"><a href="#rcode-031">031</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-validation">Input Validation</span></td>
<td>A logged-out user submitted a request using a form with an invalid action.</td>
</tr>
<tr id="rcode-032" class="eotpa-row-config">
<td class="eotpa-rcode-number"><a href="#rcode-032">032</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-config">Service Configuration</span></td>
<td>The relevant service panel is not enabled in the settings for the logged-in user.</td>
</tr>
<tr id="rcode-033" class="eotpa-row-config">
<td class="eotpa-rcode-number"><a href="#rcode-033">033</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-config">Service Configuration</span></td>
<td>The relevant service panel is not enabled in the settings for the logged-out user.</td>
</tr>
<tr id="rcode-034" class="eotpa-row-config">
<td class="eotpa-rcode-number"><a href="#rcode-034">034</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-config">Service Configuration</span></td>
<td>The configured sender email address is invalid, unverified, or inactive.</td>
</tr>
<tr id="rcode-035" class="eotpa-row-config">
<td class="eotpa-rcode-number"><a href="#rcode-035">035</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-config">OTP Expiration</span></td>
<td>A 2FA verification request was submitted after the configured validity period had expired.</td>
</tr>
<tr id="rcode-036" class="eotpa-row-limit">
<td class="eotpa-rcode-number"><a href="#rcode-036">036</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-limit">Rate Limit Enforcement</span></td>
<td>The maximum number of incorrect OTP attempts was exceeded during 2FA verification.</td>
</tr>
<tr id="rcode-037" class="eotpa-row-limit">
<td class="eotpa-rcode-number"><a href="#rcode-037">037</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-limit">Rate Limit Enforcement</span></td>
<td>An automatic OTP request for the same email address was repeated within one minute and was rejected.</td>
</tr>
<tr id="rcode-038" class="eotpa-row-success">
<td class="eotpa-rcode-number"><a href="#rcode-038">038</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-success">Successful Operation</span></td>
<td>2FA OTP verification for login was successful for a logged-in user.</td>
</tr>
<tr id="rcode-039" class="eotpa-row-success">
<td class="eotpa-rcode-number"><a href="#rcode-039">039</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-success">Successful Operation</span></td>
<td>2FA OTP verification for login was successful for a logged-out user.</td>
</tr>
<tr id="rcode-040" class="eotpa-row-failure">
<td class="eotpa-rcode-number"><a href="#rcode-040">040</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-failure">Technical Failure</span></td>
<td>Failed to insert a post required to store token key data for form approval.</td>
</tr>
<tr id="rcode-041" class="eotpa-row-success">
<td class="eotpa-rcode-number"><a href="#rcode-041">041</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-success">Successful Operation</span></td>
<td>OTP verification was successful for a logged-out user using the <code>verify_guest</code> action.</td>
</tr>
<tr id="rcode-042" class="eotpa-row-success">
<td class="eotpa-rcode-number"><a href="#rcode-042">042</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-success">Successful Operation</span></td>
<td>OTP verification for form approval was successful for a logged-in user.</td>
</tr>
<tr id="rcode-043" class="eotpa-row-success">
<td class="eotpa-rcode-number"><a href="#rcode-043">043</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-success">Successful Operation</span></td>
<td>OTP verification for form approval was successful for a logged-out user.</td>
</tr>
<tr id="rcode-044" class="eotpa-row-success">
<td class="eotpa-rcode-number"><a href="#rcode-044">044</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-success">Successful Operation</span></td>
<td>2FA OTP verification for registration was successful for a logged-in user.</td>
</tr>
<tr id="rcode-045" class="eotpa-row-success">
<td class="eotpa-rcode-number"><a href="#rcode-045">045</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-success">Successful Operation</span></td>
<td>2FA OTP verification for registration was successful for a logged-out user.</td>
</tr>
<tr id="rcode-046" class="eotpa-row-failure">
<td class="eotpa-rcode-number"><a href="#rcode-046">046</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-failure">Technical Failure</span></td>
<td>Newly registered user could not be retrieved for automatic login.</td>
</tr>
<tr id="rcode-047" class="eotpa-row-validation">
<td class="eotpa-rcode-number"><a href="#rcode-047">047</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-validation">Identity Validation</span></td>
<td>Requested email address does not belong to any existing registered user.</td>
</tr>
<tr id="rcode-048" class="eotpa-row-failure">
<td class="eotpa-rcode-number"><a href="#rcode-048">048</a></td>
<td class="eotpa-rcode-category"><span class="eotpa-rcode-tag eotpa-rcode-failure">Technical Failure</span></td>
<td>A registered user could not be retrieved using their email address for login.</td>
</tr>
</tbody>
</table>
</div>
</section>