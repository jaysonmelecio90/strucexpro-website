<?php


function set_message($msg)
{
    if (!empty($msg)) {
        $_SESSION['message'] = $msg;
    } else {
        $msg = "";
    }
}

function display_message1()
{
    if (isset($_SESSION['message'])) {
        echo $_SESSION['message'];
        unset($_SESSION['message']);
    }
}

function display_message()
{
    if (isset($_SESSION['message']) && !empty($_SESSION['message'])) {
        // Safely encode message to prevent HTML injection
        $msg = htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8');

        echo <<<HTML
        <div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Notification</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <p>{$msg}</p>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>
        <script>
          document.addEventListener('DOMContentLoaded', function () {
            var myModal = new bootstrap.Modal(document.getElementById('messageModal'));
            myModal.show();
          });
        </script>
HTML;

        // Clear message after displaying
        unset($_SESSION['message']);
    }
}

function display_message2()
{
    if (isset($_SESSION['message'])) {
        $msg = htmlspecialchars($_SESSION['message']); // safer
        echo "
        <div class='modal fade' id='messageModal' tabindex='-1' aria-hidden='true'>
          <div class='modal-dialog modal-dialog-centered'>
            <div class='modal-content'>
              <div class='modal-header bg-warning text-dark'>
                <h5 class='modal-title'>Notification</h5>
                <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
              </div>
              <div class='modal-body'>
                <p>{$msg}</p>
              </div>
              <div class='modal-footer'>
                <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>
              </div>
            </div>
          </div>
        </div>
        <script>
          var myModal = new bootstrap.Modal(document.getElementById('messageModal'));
          myModal.show();
        </script>
        ";
        unset($_SESSION['message']);
    }
}


function redirect($location)
{
    header("Location: $location");
}

function query($sql)
{
    global $connection;
    return mysqli_query($connection, $sql);
}

function confirm($result)
{
    global $connection;
    if (!$result) {
        die("Query Failed" . mysqli_error($connection));
    }
}

function escape_string($string)
{
    global $connection;
    return mysqli_real_escape_string($connection, $string);
}

function fetch_array($result)
{
    return mysqli_fetch_array($result);
}


/*************FRONT END*****************/
//get products

function get_products()
{
    $query = query("SELECT * FROM products");
    confirm($query);
    while ($row = fetch_array($query)) {

        $product = <<<DELIMETER

                <div class="col-sm-4 col-lg-4 col-md-4">
                    <div class="thumbnail">
                       <a  href="item.php?id={$row['product_id']}"> <img src="{$row['product_image']}" alt=""> </a>
                        <div class="caption">
                            <h4 class="pull-right">&#8369;{$row['product_price']}</h4>
                            <h4><a href="item.php?id={$row['product_id']}">{$row['product_title']}</a>
                            </h4>
                            <p>See more snippets like this online store item at <a target="_blank"
                                    href="http://www.bootsnipp.com">Bootsnipp - http://bootsnipp.com</a>.</p>

                        <a class="btn btn-primary" target="_blank"
                            href="../resources/cart.php?add={$row['product_id']}">Add to Cart</a>

                        </div>

                    </div>
                </div>

        DELIMETER;
        echo $product;
    }
}


//get categories

function get_categories()
{

    $query = query('SELECT * FROM categories');
    confirm($query);
    while ($row = fetch_array($query)) {
        $category_link = <<<DELIMETER
             <a href='category.php?id={$row['cat_id']}' class='list-group-item'>{$row['cat_title']}</a>
        DELIMETER;
        echo $category_link;
    }
}


function get_product_in_cat_page()
{
    $query = query("SELECT * FROM products WHERE product_category_id = " . escape_string($_GET['id']) . " ");
    confirm($query);
    while ($row = fetch_array($query)) {

        $product = <<<DELIMETER

            <div class="col-md-3 col-sm-6 hero-feature">
                <div class="thumbnail">
                    <img src="{$row['product_image']}" alt="">
                    <div class="caption">
                        <h3>{$row['product_title']}</h3>
                        <p>{$row['short_desc']}</p>
                        <p>
                            <a href="#" class="btn btn-primary">Buy Now!</a> <a href="item.php?id={$row['product_id']}" class="btn btn-default">More
                                Info</a>
                        </p>
                    </div>
                </div>
            </div>


        DELIMETER;
        echo $product;
    }
}

function get_product_in_shop_page()
{
    $query = query("SELECT * FROM products");
    confirm($query);
    while ($row = fetch_array($query)) {

        $product = <<<DELIMETER

            <div class="col-md-3 col-sm-6 hero-feature">
                <div class="thumbnail">
                    <img src="{$row['product_image']}" alt="">
                    <div class="caption">
                        <h3>{$row['product_title']}</h3>
                        <p>{$row['short_desc']}</p>
                        <p>
                            <a href="#" class="btn btn-primary">Buy Now!</a> <a href="item.php?id={$row['product_id']}" class="btn btn-default">More
                                Info</a>
                        </p>
                    </div>
                </div>
            </div>


        DELIMETER;
        echo $product;
    }
}


//get products

function get_packages()
{
    // Order by sort_order if present, then by moduleId; tolerate older schema without sort_order.
    $query = @query("SELECT * FROM strucexpackages ORDER BY sort_order ASC, moduleId ASC")
          ?: query("SELECT * FROM strucexpackages");
    confirm($query);

    echo <<<HTML
    <div class="package-toolbar">
      <div class="pkg-filter" role="tablist">
        <button class="pkg-filter-btn active" data-filter="all">All</button>
        <button class="pkg-filter-btn" data-filter="active">
          <i class="fa-solid fa-circle-check"></i> Available
        </button>
        <button class="pkg-filter-btn" data-filter="in_process">
          <i class="fa-regular fa-clock"></i> Coming Soon
        </button>
      </div>
    </div>
    <div class="row g-4 package-grid" id="packageGrid" style="margin-top: 10px;">
HTML;

    while ($row = fetch_array($query)) {
        $name   = htmlspecialchars($row['moduleName']);
        $desc   = htmlspecialchars($row['moduleDescription']);
        $img    = htmlspecialchars($row['pictureLocation']);
        $href   = htmlspecialchars($row['tutorialLocation']);
        $status = $row['status'] ?? 'active'; // legacy rows default to active

        $isActive = ($status === 'active');
        $statusClass = $isActive ? 'pkg-active' : 'pkg-inprocess';
        $btnLabel    = $isActive
            ? '<i class="fa-solid fa-circle-play me-1"></i> Video Tutorial'
            : '<i class="fa-regular fa-clock me-1"></i> Coming Soon';
        $ribbon = $isActive ? '' : '<span class="pkg-ribbon">In Process</span>';

        echo <<<HTML
        <div class="col-md-6 col-lg-4 package-item {$statusClass}" data-status="{$status}">
            <div class="card h-100 shadow-sm pkg-card">
                {$ribbon}
                <div class="pkg-img-wrap">
                  <img src="{$img}" class="card-img-top card-img-hover" alt="{$name}" />
                </div>
                <div class="card-body d-flex flex-column">
                    <h3 class="card-title">{$name}</h3>
                    <p class="card-text">{$desc}</p>
                    <a href="{$href}" class="mt-auto btn btn-primary pkg-btn">
                        {$btnLabel}
                    </a>
                </div>
            </div>
        </div>
HTML;
    }

    echo '</div>';

    // Filter behavior — small inline script so the homepage doesn't need a separate JS file.
    echo <<<JS
<script>
(function () {
  const grid = document.getElementById('packageGrid');
  if (!grid) return;
  document.querySelectorAll('.pkg-filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.pkg-filter-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const f = btn.dataset.filter;
      grid.querySelectorAll('.package-item').forEach(card => {
        card.style.display = (f === 'all' || card.dataset.status === f) ? '' : 'none';
      });
    });
  });
})();
</script>
JS;
}






function renderImageCard($imageData)
{
    $modalId = 'modal_' . uniqid();

    $imgUrl = $imageData['imgUrl'];
    $title = $imageData['title'];
    $colSize = $imageData['colSize'] ?? "col-md-3"; // default if not set
    $height = $imageData['height'] ?? "430px"; // default height

    return '
    <div class="' . $colSize . ' py-3 py-md-0">
        <div class="modal fade" id="' . $modalId . '" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-body text-center">
                        <img src="' . $imgUrl . '" alt="' . $title . '" class="img-fluid" />
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm" data-bs-toggle="modal" data-bs-target="#' . $modalId . '">
            <img src="' . $imgUrl . '" alt="' . $title . '" height="' . $height . '" class="card-img-top" />
        </div>
        <p class="text-center mt-2"><strong>' . $title . '</strong></p>
    </div>';
}

function renderVideoButtons($videos)
{
    foreach ($videos as $video) {
        $id = htmlspecialchars($video['id']);      // YouTube video ID
        $title = htmlspecialchars($video['title']); // Button text
        echo '
        <div class="col-md-12">
          <div class="dropdown d-flex flex-column">
            <button class="btn btn-primary equal-width-btn mt-2" type="button"
              onclick="playVideo(\'' . $id . '\')">
              ' . $title . '
            </button>
          </div>
        </div>';
    }
}


function renderVideoDropdown($dropdownId, $title, $videos)
{
    $html = '
    <button class="btn btn-primary dropdown-toggle equal-width-btn mt-2" type="button"
        id="' . $dropdownId . '" data-bs-toggle="dropdown" aria-expanded="false">
        ' . $title . '
    </button>
    <ul class="dropdown-menu" aria-labelledby="' . $dropdownId . '">';

    foreach ($videos as $video) {
        $html .= '<li><a class="dropdown-item" href="#" onclick="playVideo(\'' . $video['id'] . '\')">'
            . $video['label'] . '</a></li>';
    }

    $html .= '</ul>';
    return $html;
}


    $tutorialFEAExtract = [
    "FrameCe Import" => [
        ["id" => "5PIGEb6powQ?si=cYpgKDzBNTA5smHS", "label" => "How to Extract Data from FrameCe Column Member Stress"],
        ["id" => "WY4i2Xd_UtA?si=oIW4vfd572GEt5yY", "label" => "How to Extract Data from FrameCe Beam Member Stress"],
        ["id" => "WDAnEN3o-jg?si=ehvsfEaWcUb7l6Di", "label" => "How to Extract Data from FrameCe Support Reaction"],
        ["id" => "IaY_Zf6cx-g?si=G-wGsqFcdtUdt5mZ", "label" => "How to Extract Node and Member Data"],
        ["id" => "j2JlyOVzS2M?si=lxyupX6B2GjqmGVi", "label" => "How to Set Load Combinations"],
        ["id" => "rTe_Rl4-KOE?si=DF7f5i7Nd8hU293o", "label" => "How to Set Merge and Explode Multiple Element for Beam"],
        ["id" => "9lp61OmNDg0?si=GKtQYX-s8plhwabZ", "label" => "How to Set Floor Levels & Section Property Updates Before Stress Extraction"],
        ["id" => "G-F8J2BCZro?si=gyy74-qcEA-GMV2J", "label" => "How to Extract Beam Stress from FEA Software"],
        ["id" => "O-r0d6uMaeQ?si=FPz3mGRO0LfS-h0p", "label" => "How to Extract Column Stress from FEA Software"],
        ["id" => "Dpcwrxc61YU?si=PUMizFgu2mMcqSlf", "label" => "How to Extract Footing Reaction from FEA Software"],
    ],
    "STAAD Import" => [
        ["id" => "SXroRgGs010?si=iUJjt0fP0O4HIlrW", "label" => "How to Extract Node and Member Data"],
        ["id" => "j2JlyOVzS2M?si=lxyupX6B2GjqmGVi", "label" => "How to Set Load Combinations"],
        ["id" => "rTe_Rl4-KOE?si=DF7f5i7Nd8hU293o", "label" => "How to Set Merge and Explode Multiple Element for Beam"],
        ["id" => "9lp61OmNDg0?si=GKtQYX-s8plhwabZ", "label" => "How to Set Floor Levels & Section Property Updates Before Stress Extraction"],
        ["id" => "G-F8J2BCZro?si=gyy74-qcEA-GMV2J", "label" => "How to Extract Beam Stress  from FEA Software"],
        ["id" => "O-r0d6uMaeQ?si=FPz3mGRO0LfS-h0p", "label" => "How to Extract Column Stress from FEA Software"],
        ["id" => "Dpcwrxc61YU?si=PUMizFgu2mMcqSlf", "label" => "How to Extract Footing Reaction from FEA Software"],
    ],
    "ETABS Import" => [
        ["id" => "iiQ5U2ZqmXs?si=uQo-dn1IGpGldnCW", "label" => "Data Import to StrucEx Beam"],
        ["id" => "j2JlyOVzS2M?si=lxyupX6B2GjqmGVi", "label" => "How to Set Load Combinations"],
        ["id" => "9lp61OmNDg0?si=GKtQYX-s8plhwabZ", "label" => "How to Set Floor Levels & Section Property Updates Before Stress Extraction"],
        ["id" => "G-F8J2BCZro?si=gyy74-qcEA-GMV2J", "label" => "How to Extract Beam Stress  from FEA Software"],
        ["id" => "O-r0d6uMaeQ?si=FPz3mGRO0LfS-h0p", "label" => "How to Extract Column Stress from FEA Software"],
        ["id" => "Dpcwrxc61YU?si=PUMizFgu2mMcqSlf", "label" => "How to Extract Footing Reaction from FEA Software"],
    ]
];


$tutorialSections = [
    "Introduction" => [
        ["id" => "z-tNxyVXHH4?si=-QjFfgzZKSwqb1t8", "label" => "Start Open File - (New File, Open File, Recent File)"],
        ["id" => "GeLRCinBMkY?si=Bof3EBkcI6llSuap", "label" => "General Panel - (Project Detail Form, Input Form, Save Form)"],
        ["id" => "GeQmr_K-neS88?si=wviXC57Qn2EA0MZs", "label" => "Menu Panel - (Save Data, Edit Data, Remove Data)"],
        ["id" => "xRfsIG8WWhg?si=rQ1JGpaFVQ3uwe3n", "label" => "Calculate Panel - (Calculate Beam, Auto Design)"],
        ["id" => "LFzYoakC1uw?si=_mFf8xwHKAitMImz", "label" => "Report Panel - (Summary, Detailed Calculation Report)"],
        ["id" => "Ir9Ua6AMS7A?si=nCO6tC53xen-vG87", "label" => "Export Dxf Panel - (Dxf Drawing Schedule)"],
    ],
    "FrameCe Import" => [
        ["id" => "vTRMyREC0Po?si=dKzxJRxYTk8jrBSU", "label" => "How to Extract Data from FrameCe Column Member"],
        ["id" => "OIFhIBN6Drc?si=g-niRPvXK-ZHm853", "label" => "How to Extract Data from FrameCe Beam Member"],
        ["id" => "qGXoQyJWPQQ?si=dxxAZqQu5DsKcF-H", "label" => "How to Extract Set Node and Member Data"],
        ["id" => "jh5RLnD8-AY?si=SqCe8NpxLZFGhG5v", "label" => "How to Set Load Combinations"],
        ["id" => "Hq4-Q_7N_Bw?si=X8toit53Q5nmowFN", "label" => "How to Set Merge and Explode Multiple Element for Beam"],
    ],
    "STAAD Import" => [
        ["id" => "bRkOYNCkmJQ?si=tr3e89PCgwyeSfJD", "label" => "Data Import to StrucEx Beam"],
    ],
    "ETABS Import" => [
        ["id" => "iiQ5U2ZqmXs?si=uQo-dn1IGpGldnCW", "label" => "Data Import to StrucEx Beam"],
    ],
    "Random Tutorial" => [
        ["id" => "Qyl1phEluW4?si=wMuMg7HG-SO8oEs9", "label" => "Sample Beam Design Work"],
        ["id" => "sBIP3fvSJFE?si=3zbO2Qu1_6uKp8y5", "label" => "Beam Feature, Group Design"],
        ["id" => "yIZeDKoplbI?si=jwstq-Xo8umCuHYB", "label" => "FrameCe Beam Random Tutorial 1"],
        ["id" => "DW4GFVyF9ro?si=r1PvuVpPAtgVxAgU", "label" => "StrucEx Beam Start-End Member Determination"],
    ]
];

$beamGallery = [
    ["imgUrl" => "https://github.com/jaysonmelecio90/Website-Picture/blob/main/Beam%20Sample.png?raw=true", "title" => "Summary Calculation", "colSize" => "col-md-3"],
    ["imgUrl" => "https://github.com/jaysonmelecio90/Website-Picture/blob/main/Beam%20Shear%20Torsion%20Result.png?raw=true", "title" => "Shear Torsion Calculation", "colSize" => "col-md-3"],
    ["imgUrl" => "https://github.com/jaysonmelecio90/Website-Picture/blob/main/Beam%20Crack%20Width%20Check.png?raw=true", "title" => "Crack and Deflection Calculation", "colSize" => "col-md-3"],
    ["imgUrl" => "https://github.com/jaysonmelecio90/Website-Picture/blob/main/Beam%20Code%20Limits.png?raw=true", "title" => "Code Limits Calculation", "colSize" => "col-md-3"],
];

$slabGallery = [
    ["imgUrl" => "https://github.com/jaysonmelecio90/Website-Picture/blob/main/Slab_TwoWay.png?raw=true", "title" => "Two-way Slab Calculation", "colSize" => "col-md-4", "height" => "530px"],
    ["imgUrl" => "https://github.com/jaysonmelecio90/Website-Picture/blob/main/Slab_OneWay.png?raw=true", "title" => "One-way Slab Calculation", "colSize" => "col-md-4", "height" => "530px"],
    ["imgUrl" => "https://github.com/jaysonmelecio90/Website-Picture/blob/main/Slab_Canti.png?raw=true", "title" => "Cantilever Slab Calculation", "colSize" => "col-md-4", "height" => "530px"],
];

$retainingWallGallery = [
    ["imgUrl" => "https://github.com/jaysonmelecio90/Website-Picture/blob/main/RetainingWall%20Sample1.jpg?raw=true", "title" => "Sample-1 Calculation", "colSize" => "col-md-4", "height" => "530px"],
    ["imgUrl" => "https://github.com/jaysonmelecio90/Website-Picture/blob/main/RetainingWall%20Sample2.jpg?raw=true", "title" => "Sample-2 Calculation", "colSize" => "col-md-4", "height" => "530px"],
    ["imgUrl" => "https://github.com/jaysonmelecio90/Website-Picture/blob/main/RetainingWall%20Sample3.jpg?raw=true", "title" => "Sample-3 Calculation", "colSize" => "col-md-4", "height" => "530px"],
];

/* ============================================================
 * License integration (cross-DB — u525234982_StrucExData)
 * ============================================================
 * The desktop app stores license records in a separate database.
 * These helpers read from that DB so the website can show a user
 * their active licenses on the Dashboard.
 *
 *   - get_user_program_holder($employeename): looks up the linked
 *     ProgramHolderName for the logged-in projman_user.
 *   - set_user_program_holder($employeename, $holder): persists
 *     the link so the user only enters their full name once.
 *   - get_user_licenses($holderName): returns license rows from
 *     ProgramDataList for the given holder.
 *   - get_license_summary($holderName): quick counts for badges.
 * ============================================================ */

function get_user_program_holder($employeename)
{
    global $connection;
    $name = mysqli_real_escape_string($connection, $employeename);

    $result = @mysqli_query(
        $connection,
        "SELECT program_holder_name FROM projman_user
          WHERE employeename = '{$name}' LIMIT 1"
    );

    if ($result && $row = mysqli_fetch_assoc($result)) {
        return $row['program_holder_name'] ?? '';
    }
    return '';
}

function set_user_program_holder($employeename, $holderName)
{
    global $connection;
    $name   = mysqli_real_escape_string($connection, $employeename);
    $holder = mysqli_real_escape_string($connection, $holderName);

    return @mysqli_query(
        $connection,
        "UPDATE projman_user SET program_holder_name = '{$holder}'
          WHERE employeename = '{$name}'"
    );
}

function get_user_licenses($holderName)
{
    global $connection_license;
    if (!$connection_license || empty($holderName)) {
        return [];
    }

    $holder = mysqli_real_escape_string($connection_license, $holderName);

    $result = @mysqli_query(
        $connection_license,
        "SELECT ProgramName, ProgramModuleID, ProgramType, ProgramDate, FrameCE
           FROM ProgramDataList
          WHERE ProgramHolderName = '{$holder}'
          ORDER BY ProgramModuleID ASC"
    );

    $licenses = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $licenses[] = $row;
        }
    }
    return $licenses;
}

function get_license_summary($holderName)
{
    $licenses = get_user_licenses($holderName);
    $today    = new DateTime('today');

    $summary = ['total' => 0, 'full' => 0, 'subs' => 0, 'expired' => 0];
    foreach ($licenses as $lic) {
        $summary['total']++;
        $type = strtolower(trim($lic['ProgramType'] ?? ''));
        if ($type === 'full') $summary['full']++;
        if ($type === 'subs') $summary['subs']++;

        // Subs licenses have an expiry date; Full licenses do not expire.
        if ($type === 'subs' && !empty($lic['ProgramDate'])) {
            $exp = @DateTime::createFromFormat('m/d/Y', $lic['ProgramDate'])
                ?: @DateTime::createFromFormat('n/j/Y', $lic['ProgramDate'])
                ?: @date_create($lic['ProgramDate']);
            if ($exp instanceof DateTime && $exp < $today) {
                $summary['expired']++;
            }
        }
    }
    return $summary;
}

function render_license_panel($employeename)
{
    $holder = get_user_program_holder($employeename);
    $licenses = $holder ? get_user_licenses($holder) : [];
    $summary  = $holder ? get_license_summary($holder) : ['total'=>0,'full'=>0,'subs'=>0,'expired'=>0];

    $holderSafe = htmlspecialchars($holder, ENT_QUOTES);
    $today = new DateTime('today');

    echo <<<HTML
<div class="license-panel">
  <div class="license-head">
    <div>
      <h4 class="mb-1"><i class="fa-solid fa-id-card-clip me-2 text-success"></i>My StrucEx Licenses</h4>
      <small class="text-muted">License records pulled from the StrucExData server.</small>
    </div>
HTML;

    if ($holder) {
        echo <<<HTML
    <div class="license-stats">
      <span class="lic-chip"><strong>{$summary['total']}</strong> total</span>
      <span class="lic-chip lic-full"><strong>{$summary['full']}</strong> Full</span>
      <span class="lic-chip lic-subs"><strong>{$summary['subs']}</strong> Subs</span>
HTML;
        if ($summary['expired'] > 0) {
            echo "<span class=\"lic-chip lic-exp\"><strong>{$summary['expired']}</strong> Expired</span>";
        }
        echo "</div>";
    }

    echo "</div>";

    // ---------- No holder linked yet ----------
    if (!$holder) {
        echo <<<HTML
    <div class="license-link-card">
      <p class="mb-2"><strong>Link your StrucEx license</strong></p>
      <p class="text-muted small mb-3">
        Enter the exact <em>Holder Name</em> registered with your desktop app
        (e.g. as it appears on your activation receipt). We'll show all
        license records tied to that name.
      </p>
      <form method="post" class="d-flex gap-2 flex-wrap">
        <input type="text" name="link_holder_name" class="form-control"
               placeholder="e.g. Juan Dela Cruz CE" required style="max-width:420px;">
        <button class="btn btn-success" type="submit" name="link_holder_submit">
          <i class="fa-solid fa-link me-1"></i> Link
        </button>
      </form>
    </div>
HTML;
        return;
    }

    // ---------- Has holder, no licenses ----------
    if (empty($licenses)) {
        echo <<<HTML
    <div class="alert alert-warning">
      No licenses found for <strong>{$holderSafe}</strong>.
      <form method="post" class="mt-2">
        <button class="btn btn-sm btn-outline-secondary" type="submit" name="unlink_holder_submit">
          <i class="fa-solid fa-unlink me-1"></i> Unlink and try a different name
        </button>
      </form>
    </div>
HTML;
        return;
    }

    // ---------- Render license table ----------
    echo <<<HTML
    <div class="license-current">
      Linked to: <strong>{$holderSafe}</strong>
      <form method="post" class="d-inline ms-2">
        <button class="btn btn-link btn-sm p-0" type="submit" name="unlink_holder_submit">
          <i class="fa-solid fa-arrow-rotate-left"></i> change
        </button>
      </form>
    </div>

    <div class="license-grid">
HTML;

    foreach ($licenses as $lic) {
        $name   = htmlspecialchars($lic['ProgramName']);
        $type   = htmlspecialchars($lic['ProgramType']);
        $date   = htmlspecialchars($lic['ProgramDate']);
        $frame  = htmlspecialchars($lic['FrameCE'] ?? '');
        $module = (int)$lic['ProgramModuleID'];

        $typeKey = strtolower(trim($lic['ProgramType'] ?? ''));
        $isSubs  = ($typeKey === 'subs');
        $expClass = '';
        $expLabel = $isSubs ? "Renews / Expires" : "Activated";
        if ($isSubs && !empty($lic['ProgramDate'])) {
            $exp = @DateTime::createFromFormat('m/d/Y', $lic['ProgramDate'])
                ?: @DateTime::createFromFormat('n/j/Y', $lic['ProgramDate'])
                ?: @date_create($lic['ProgramDate']);
            if ($exp instanceof DateTime && $exp < $today) {
                $expClass = 'lic-card-expired';
            }
        }

        $badgeClass = $isSubs ? 'lic-badge-subs' : 'lic-badge-full';

        echo <<<HTML
      <div class="lic-card {$expClass}">
        <div class="lic-card-head">
          <span class="lic-mod-id">#{$module}</span>
          <span class="lic-badge {$badgeClass}">{$type}</span>
        </div>
        <h6 class="lic-name">{$name}</h6>
        <div class="lic-meta">
          <span><i class="fa-regular fa-calendar"></i> {$expLabel}: {$date}</span>
HTML;
        if (!empty($frame)) {
            echo "<span><i class=\"fa-solid fa-cube\"></i> {$frame}</span>";
        }
        echo "</div></div>";
    }

    echo "</div></div>";
}


function send_message()
{
    if (isset($_POST['submit'])) {

        $to = 'cdengineering2014@gmail.com';
        $fromname = $_POST['name'];
        $subject = $_POST['subject'];
        $email = $_POST['email'];
        $message = $_POST['message'];

        $headers = "From: {$fromname} {$email}";


        $result = mail($to, $subject, $message, $headers);

        if ($result) {
            set_message("Your Message has been sent");
            echo "Your Message has been sent";
        } else {
            set_message("Your Message has not been sent");
            echo "Your Message has not been sent";
        }
    }
}


/* ============================================================
 * Catalog helpers — used by tutorial pages and the Coming Soon
 * placeholder to cross-link visitors to other modules.
 * ============================================================ */

function get_all_packages()
{
    global $connection;
    $packages = [];
    $result = @mysqli_query(
        $connection,
        "SELECT moduleId, moduleName, moduleDescription, pictureLocation, tutorialLocation, status, tutorial_key
           FROM strucexpackages
          ORDER BY status DESC, sort_order ASC, moduleId ASC"
    );
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $packages[] = $row;
        }
    }
    return $packages;
}

function get_package_by_key($key)
{
    global $connection;
    $k = mysqli_real_escape_string($connection, $key);
    $result = @mysqli_query(
        $connection,
        "SELECT * FROM strucexpackages WHERE tutorial_key = '{$k}' LIMIT 1"
    );
    return ($result && $row = mysqli_fetch_assoc($result)) ? $row : null;
}

function render_in_process_panel($tutorialKey = '', $packageRow = null)
{
    $name = $packageRow['moduleName'] ?? 'This module';
    $desc = $packageRow['moduleDescription'] ?? 'Tutorial content for this module is in production.';
    $img  = $packageRow['pictureLocation'] ?? 'https://cdn-icons-png.flaticon.com/512/2920/2920078.png';

    $nameSafe = htmlspecialchars($name);
    $descSafe = htmlspecialchars($desc);
    $imgSafe  = htmlspecialchars($img);

    echo <<<HTML
<div class="udemy-shell">
  <div class="in-process-card">
    <div class="ip-icon-col">
      <img src="{$imgSafe}" alt="{$nameSafe}" />
    </div>
    <div class="ip-body">
      <span class="ip-pill"><i class="fa-regular fa-clock"></i> Tutorial In Process</span>
      <h2>{$nameSafe} — Coming Soon</h2>
      <p>{$descSafe}</p>
      <p class="ip-sub">
        We're recording this course right now. In the meantime, explore the modules
        already available below, or download StrucEx and start designing today.
      </p>
      <div class="ip-actions">
        <a href="../index.php#packages" class="btn btn-primary">
          <i class="fa-solid fa-grip"></i> Browse All Modules
        </a>
        <a href="https://github.com/jaysonmelecio90/StructuralExcelProgramVersion/raw/refs/heads/main/Structural%20Excel%20Program.exe"
           class="btn btn-outline-success">
          <i class="fa-solid fa-download"></i> Download StrucEx
        </a>
      </div>
    </div>
  </div>
HTML;

    render_other_packages_strip($tutorialKey);

    echo "</div>";
}

function render_other_packages_strip($currentKey = '')
{
    $all = get_all_packages();
    if (empty($all)) return;

    echo <<<HTML
<div class="other-packages">
  <div class="other-head">
    <h3>Other Modules</h3>
    <small>Click any module to view its tutorial or status.</small>
  </div>
  <div class="other-grid">
HTML;

    foreach ($all as $pkg) {
        if (!empty($currentKey) && $pkg['tutorial_key'] === $currentKey) continue;

        $name = htmlspecialchars($pkg['moduleName']);
        $img  = htmlspecialchars($pkg['pictureLocation']);
        // For tutorial pages we live in /tutorial/, so URLs there are relative; index sets ../index.php.
        $href = htmlspecialchars($pkg['tutorialLocation']);
        $isInTutorialDir = (strpos($href, 'tutorial/') === 0);
        if ($isInTutorialDir) $href = substr($href, strlen('tutorial/'));

        $status = $pkg['status'] ?? 'active';
        $tag = ($status === 'active')
             ? '<span class="other-tag other-tag-active"><i class="fa-solid fa-circle-check"></i> Available</span>'
             : '<span class="other-tag other-tag-soon"><i class="fa-regular fa-clock"></i> Soon</span>';

        echo <<<HTML
    <a href="{$href}" class="other-card">
      <img src="{$img}" alt="{$name}">
      <div class="other-meta">
        <strong>{$name}</strong>
        {$tag}
      </div>
    </a>
HTML;
    }

    echo "</div></div>";
}


/* ============================================================
 * Udemy-style tutorial helpers
 * ============================================================
 * - get_tutorial_videos($key): returns ['Section Name' => [['id'=>..., 'label'=>..., 'duration'=>...], ...]]
 *   Pulls from tutorial_videos table; falls back to legacy hardcoded arrays
 *   if the table is empty/missing (so pages keep working before the SQL is run).
 *
 * - render_udemy_player($sections, $tutorialKey): renders the full Udemy layout
 *   (sticky video player + collapsible curriculum sidebar).
 * ============================================================ */

function get_tutorial_videos($tutorialKey)
{
    global $connection;

    $sections = [];
    $key = mysqli_real_escape_string($connection, $tutorialKey);

    // Try DB first. Suppress errors if the table doesn't exist yet.
    $result = @mysqli_query(
        $connection,
        "SELECT section_name, video_youtube_id, label, duration
           FROM tutorial_videos
          WHERE tutorial_key = '{$key}' AND is_active = 1
          ORDER BY section_order ASC, lesson_order ASC, id ASC"
    );

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $sections[$row['section_name']][] = [
                'id'       => $row['video_youtube_id'],
                'label'    => $row['label'],
                'duration' => $row['duration'] ?? '',
            ];
        }
        return $sections;
    }

    // ---------- Fallback: legacy hardcoded arrays ----------
    global $tutorialSections, $tutorialFEAExtract;

    $fallbackMap = [
        'beam'      => $tutorialSections ?? [],
        'fea'       => $tutorialFEAExtract ?? [],
        'slab'      => [
            'Getting Started' => [
                ['id' => 'R0L6Vc6Cjmc?si=ZgyMy4WZkRaZ-oBp', 'label' => 'Open - (New, Open and Recent File)'],
            ],
            'Sample Calculations' => [
                ['id' => '6v805af2pRQ?si=2y2qDbQWFx0fSHDF', 'label' => 'Sample Calculation - (Older Version)'],
            ],
        ],
        'retaining' => [
            'Getting Started' => [
                ['id' => 'V3zTV7sr6Mw?si=7OFjMABX_6X_bNNp', 'label' => 'Open - (New, Open and Recent File)'],
            ],
            'Sample Calculations' => [
                ['id' => 'Gv9V4EwAiCE?si=OSa1pRIbmDcpXuzS', 'label' => 'Sample Calculation'],
            ],
        ],
    ];

    return $fallbackMap[$tutorialKey] ?? [];
}


function render_udemy_player($sections, $tutorialKey = '')
{
    if (empty($sections)) {
        render_in_process_panel($tutorialKey);
        return;
    }

    // Find the very first lesson to use as the default video
    $firstId = '';
    $firstLabel = '';
    foreach ($sections as $secName => $videos) {
        if (!empty($videos)) {
            $firstId    = $videos[0]['id'];
            $firstLabel = $videos[0]['label'];
            break;
        }
    }

    // Totals
    $totalLessons  = 0;
    $totalSections = count($sections);
    foreach ($sections as $videos) { $totalLessons += count($videos); }

    $firstIdSafe    = htmlspecialchars($firstId, ENT_QUOTES);
    $firstLabelSafe = htmlspecialchars($firstLabel, ENT_QUOTES);

    echo <<<HTML
<div class="udemy-shell">
  <div class="udemy-grid">

    <!-- Video Stage -->
    <div class="udemy-stage">
      <div class="udemy-player-wrap">
        <iframe id="youtubePlayer" class="udemy-player"
          src="https://www.youtube.com/embed/{$firstIdSafe}"
          title="YouTube video player" frameborder="0"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
          referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
      </div>
      <div class="udemy-stage-meta">
        <h2 id="currentLessonTitle" class="udemy-lesson-title">{$firstLabelSafe}</h2>
        <div class="udemy-meta-row">
          <span class="udemy-chip"><i class="fa-solid fa-graduation-cap"></i> {$totalSections} sections</span>
          <span class="udemy-chip"><i class="fa-solid fa-play-circle"></i> {$totalLessons} lessons</span>
          <span class="udemy-chip udemy-chip-accent"><i class="fa-brands fa-youtube"></i> Video Tutorial</span>
        </div>
      </div>
    </div>

    <!-- Curriculum Sidebar -->
    <aside class="udemy-curriculum">
      <div class="udemy-curriculum-head">
        <h3>Course Curriculum</h3>
        <small>{$totalSections} sections &middot; {$totalLessons} lessons</small>
      </div>
      <div class="udemy-sections" id="udemySections">
HTML;

    $sIdx = 0;
    foreach ($sections as $sectionName => $videos) {
        $sIdx++;
        $lessonCount = count($videos);
        $secId   = 'sec_' . $sIdx;
        $secName = htmlspecialchars($sectionName);
        // First section open by default
        $openClass = ($sIdx === 1) ? 'open' : '';

        echo <<<HTML
        <div class="udemy-section {$openClass}" data-section="{$secId}">
          <button class="udemy-section-head" type="button" onclick="toggleSection(this)">
            <span class="udemy-section-title">
              <i class="fa-solid fa-chevron-down udemy-chevron"></i>
              {$secName}
            </span>
            <span class="udemy-section-count">{$lessonCount} lessons</span>
          </button>
          <ul class="udemy-lessons">
HTML;

        foreach ($videos as $i => $v) {
            $vid     = htmlspecialchars($v['id'], ENT_QUOTES);
            $label   = htmlspecialchars($v['label']);
            $dur     = isset($v['duration']) && $v['duration'] !== '' ? htmlspecialchars($v['duration']) : '';
            $durHtml = $dur !== '' ? "<span class=\"udemy-duration\">{$dur}</span>" : "<span class=\"udemy-duration\"><i class=\"fa-regular fa-clock\"></i></span>";

            // Mark very first lesson of very first section as active
            $activeClass = ($sIdx === 1 && $i === 0) ? 'active' : '';

            echo <<<HTML
            <li class="udemy-lesson {$activeClass}" onclick="playLesson(this, '{$vid}', '{$label}')">
              <span class="udemy-lesson-icon"><i class="fa-solid fa-circle-play"></i></span>
              <span class="udemy-lesson-text">{$label}</span>
              {$durHtml}
            </li>
HTML;
        }

        echo "</ul></div>";
    }

    echo <<<HTML
      </div>
    </aside>

  </div>
</div>

<script>
  function toggleSection(btn) {
    btn.parentElement.classList.toggle('open');
  }
  function playLesson(el, videoId, title) {
    document.getElementById('youtubePlayer').src =
      'https://www.youtube.com/embed/' + videoId + '?autoplay=1';
    document.getElementById('currentLessonTitle').textContent = title;
    document.querySelectorAll('.udemy-lesson').forEach(l => l.classList.remove('active'));
    el.classList.add('active');
    if (window.innerWidth < 992) {
      document.querySelector('.udemy-stage')
              .scrollIntoView({behavior:'smooth', block:'start'});
    }
  }
</script>
HTML;
}


?>