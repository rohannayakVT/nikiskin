
<style>
    /* Container */
.container3 {
    max-width: 1000px;
    margin: auto;
    padding: 0 15px;
}

/* Search Form */
.search-form {
    display: flex;
    gap: 10px;
    margin-bottom: 25px;
}

.search-form input {
    flex: 1;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
}

.search-form button {
    padding: 12px 20px;
    background: #F34677;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: 500;
}

.search-form button:hover {
    background: #d83260;
}

/* Table */
.members-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
}

.members-table thead {
    background: #f5f5f5;
}

.members-table th,
.members-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
    
}

.members-table tr:hover {
    background: #fafafa;
}

/* Responsive Table */
@media (max-width: 768px) {

    .search-form {
        flex-direction: column;
    }

    .members-table thead {
        display: none;
    }

    .members-table tr {
        display: block;
        margin-bottom: 15px;
        border: 1px solid #eee;
        border-radius: 6px;
        padding: 10px;
    }

    .members-table td {
        display: flex;
        justify-content: space-between;
        padding: 8px 10px;
        border: none;
        font-size: 13px;
    }

    .members-table td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #555;
    }
}

</style>

    <div class="offcanvas-overlay"></div>
    <!-- offcanvas-overlay -->
    <!-- header end -->

    <div class="header-gutter home"></div>
    <!-- header end -->

    <!-- page-banner start -->
    <section class="page-banner pt-xs-60 pt-sm-80 overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="page-banner__content mb-xs-10 mb-sm-15 mb-md-15 mb-20">
                    <div class="transparent-text">Life Member</div>
                    <div class="page-title">
                        <h1>Life <span>Member</span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Life Member
                        </li>
                    </ol>
                </nav>
            </div>

            <div class="col-md-6">
                <div class="page-banner__media mt-xs-30 mt-sm-40">
                     <img src="<?= base_url('uploads/')?>/img/page-banner/page-banner-start.svg" class="img-fluid start" alt="">
                    <img src="<?= base_url('uploads/')?>/img/page-banner/page-banner.jpg" class="img-fluid" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- page-banner end -->

<div style="display: flex; justify-content: center; align-items: center; padding-top: 30px;">
   
    <h6 class="sub-title fw-500 color-red text-uppercase mb-10">
            <img src="<?= base_url('uploads/')?>/img/home/line.svg" class="img-fluid mr-10" alt="">
             Life Member
          </h6>
</div>

<!-- Members List with Improved UI + Live Search -->
<section class="members-list pt-60 pb-80">
  <div class="container3">

    <!-- Search Bar -->
    <div class="search-bar-wrap">
      <div class="search-left">
        <label class="visually-hidden" for="member-search">Search members</label>
        <input id="member-search" type="search" name="search" placeholder="Search by Name" autocomplete="off">
        <button id="clear-search" class="clear-btn" title="Clear search" aria-label="Clear search">&times;</button>
      </div>

      <div class="search-right">
        <div id="results-count">Showing <strong id="visible-count">0</strong> of <span id="total-count">0</span></div>
        <select id="per-page" title="Rows per page" aria-label="Rows per page">
          <option value="0">All</option>
          <option value="5">5</option>
          <option value="10" selected>10</option>
          <option value="25">25</option>
        </select>
      </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
      <table class="members-table" id="members-table" aria-describedby="table-desc">
        <caption id="table-desc" class="visually-hidden">List of AAJO life members</caption>
        <thead>
          <tr>
            <th>Sl. No</th>
            <th>Profile Photo</th>
            <th>Name</th>
            <th>Degree</th>
            <!--<th>Email</th>-->
            <!-- Optional column (hidden if absent) -->
            <!-- <th class="col-memberid">Member ID</th> -->
            <th>School</th>
            <th>Year Of Passing</th>
          </tr>
        </thead>
       <tbody>
<?php if (!empty($members)): ?>
    <?php foreach ($members as $index => $member): ?>
        <tr>
            <td data-label="Sl. No">
                <?= $index + 1 ?>
            </td>
              <td>
        <?php
            $photoPath = 'uploads/images/profile_photo/' . $member['profile_photo'];

            if (!empty($member['profile_photo']) && 
                file_exists(FCPATH . $photoPath)) {
        ?>
           <img src="<?= base_url($photoPath); ?>"
     style="width:70px;height:70px;object-fit:cover;">

        <?php } else { ?>
            <img src="<?= base_url('uploads/images/profile_photo/noimg.jpg'); ?>"
                 style="width:50px;height:50px;border-radius:50%;object-fit:cover;">
        <?php } ?>
        </td>

            <td data-label="Life Members Name" data-orig="<?= strtoupper($member['full_name']) ?>">
                <?= strtoupper($member['full_name']) ?>
            </td>

            <td data-label="Degree" data-orig="<?= $member['degree'] ?? '-' ?>">
                <?= $member['degree'] ?? '-' ?>
            </td>

            <!-- <td data-label="email" data-orig="<?= $member['email'] ?? '-' ?>">-->
            <!--    <?= $member['email'] ?? '-' ?>-->
            <!--</td>-->

           

            <td class="school" data-label="school" data-orig="<?= $member['school'] ?>">
                <?= $member['school'] ?>
            </td>

            <td data-label="year_of_passing" data-orig="<?= $member['year_of_passing'] ?>">
                <?= $member['year_of_passing'] ?>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="5" class="text-center">
            No life members found
        </td>
    </tr>
<?php endif; ?>
</tbody>

      </table>
    </div>

    <!-- Pagination (client-side) -->
    <div class="table-footer">
      <div id="pagination" class="pagination"></div>
    </div>

  </div>
</section>

<!-- Styles -->
<style>
/* Basic container */
.container3 { max-width: 1100px; margin: 0 auto; padding: 0 16px; }

/* Search bar */
.search-bar-wrap {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  align-items: center;
  margin-bottom: 18px;
}
.search-left { position: relative; flex: 1; }
#member-search {
  width: 100%;
  padding: 12px 44px 12px 16px;
  border-radius: 8px;
  border: 1px solid #e6e6e6;
  font-size: 15px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.03);
}
#member-search:focus { outline: none; border-color: #F34677; box-shadow: 0 6px 18px rgba(243,70,119,0.08); }
.clear-btn {
  position: absolute;
  right: 8px;
  top: 50%;
  transform: translateY(-50%);
  background: transparent;
  border: none;
  font-size: 20px;
  color: #888;
  cursor: pointer;
  display: none;
}
.clear-btn.visible { display: block; }

/* right side controls */
.search-right { display:flex; gap:12px; align-items:center; white-space:nowrap; }
#results-count { font-size: 14px; color: #333; }
#per-page { padding: 8px 10px; border-radius:6px; border:1px solid #ddd; }

/* Table */
.table-responsive { overflow-x:auto; background: #fff; border-radius:10px; box-shadow: 0 15px 40px rgba(12,12,12,0.04); }
.members-table { width:100%; border-collapse: collapse; min-width: 680px; }
.members-table thead { background:#fafafa; }
.members-table th, .members-table td {
  padding: 12px 16px; text-align:left; font-size:14px; border-bottom:1px solid #f1f1f1;
}
.members-table tbody tr { transition: background .15s ease; }
.members-table tbody tr:hover { background: #fcfcfc; }

/* mark highlight */
.members-table td mark {
  background: #fff08a;
  color: #222;
  padding: 0 2px;
  border-radius:2px;
}

/* responsive: turn rows into cards on very small screens */
@media (max-width: 768px) {
  .search-bar-wrap { flex-direction: column; align-items: stretch; }
  #per-page { margin-left: auto; }
  .members-table thead { display:none; }
  .members-table, .members-table tbody, .members-table tr, .members-table td { display:block; width:100%; }
  .members-table tr { margin-bottom:12px; border-radius:8px; border:1px solid #eee; padding:10px; }
  .members-table td { padding:8px 10px; border: none; display:flex; justify-content:space-between; }
  .members-table td::before { content: attr(data-label); font-weight:600; color:#666; margin-right:10px; flex:0 0 45%; text-align:left; }
  .members-table td span.value { flex:1; text-align:right; }
}

/* pagination */
.table-footer { display:flex; justify-content:flex-end; margin-top:12px; gap:8px; }
.pagination button { padding:8px 12px; border-radius:6px; border:1px solid #eee; background:#fff; cursor:pointer; }
.pagination button.active { background:#F34677; color:#fff; border-color:#F34677; }
.visually-hidden { position:absolute !important; height:1px; width:1px; overflow:hidden; clip:rect(1px,1px,1px,1px); white-space:nowrap; }
</style>

<!-- Logic: Live Search + Highlight + Pagination (client-side) -->
<script>
(function(){
  // helpers
  const $ = s => document.querySelector(s);
  const $$ = s => Array.from(document.querySelectorAll(s));
  const debounce = (fn, wait=250) => {
    let t; return (...args) => { clearTimeout(t); t = setTimeout(()=>fn(...args), wait); };
  };

  // elements
  const searchInput = $('#member-search');
  const clearBtn = $('#clear-search');
  const table = $('#members-table');
  const tbody = table.querySelector('tbody');
  const rows = Array.from(tbody.querySelectorAll('tr'));
  const visibleCountEl = $('#visible-count');
  const totalCountEl = $('#total-count');
  const perPageSel = $('#per-page');
  const paginationWrap = $('#pagination');

  // store original text for each cell to allow safe highlight
  rows.forEach(row => {
    row.dataset.orig = row.innerHTML; // fallback
   row.querySelectorAll('td').forEach(td => {
  if (td.querySelector('img')) return; // SKIP PHOTO CELL
  td.dataset.orig = td.textContent.trim();
});

  });

  // initial counts
  totalCountEl.textContent = rows.length;

  // Utility: normalize string for search
  function norm(s) {
    return (s||'').toString().trim().toLowerCase();
  }

  // highlight helper: set innerHTML safely using data-orig
  function highlightCell(td, queryRegex) {
    const original = td.dataset.orig || td.textContent;
    if (!queryRegex) { td.innerHTML = escapeHtml(original); return; }
    const replaced = original.replace(queryRegex, match => `<mark>${escapeHtml(match)}</mark>`);
    td.innerHTML = replaced;
  }

  // escape html
  function escapeHtml(str) {
    return (str+'').replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]));
  }

  // Match a row for multiple tokens
  function rowMatches(row, tokens) {
    if (tokens.length === 0) return true;
    // gather searchable text: name, bce, memberid, phone
    const cells = row.querySelectorAll('td');
    const texts = Array.from(cells).map(td => td.dataset.orig || td.textContent).join(' | ').toLowerCase();
    // each token must appear somewhere
    return tokens.every(tok => texts.indexOf(tok) !== -1);
  }

  // Build regex for highlighting (escape tokens)
  function tokensToRegex(tokens) {
    if (!tokens || tokens.length===0) return null;
    // join tokens into alternation, but escape regex special chars
    const escaped = tokens.map(t => t.replace(/[.*+?^${}()|[\]\\]/g,'\\$&'));
    // match longest first to avoid nested
    escaped.sort((a,b)=>b.length-a.length);
    return new RegExp('('+escaped.join('|')+')','ig');
  }

  // Pagination helpers (client side)
  let currentPage = 1;
  function paginateRows(visibleRows) {
    const perPage = parseInt(perPageSel.value,10) || 0; // 0 => all
    const total = visibleRows.length;
    if (!perPage || perPage <= 0) {
      // show all, clear pagination
      visibleRows.forEach(r=> r.style.display = '');
      paginationWrap.innerHTML = '';
      visibleCountEl.textContent = total;
      return;
    }
    const pages = Math.max(1, Math.ceil(total / perPage));
    if (currentPage > pages) currentPage = 1;
    const start = (currentPage -1)*perPage;
    const end = start + perPage;
    visibleRows.forEach((r, idx) => {
      r.style.display = (idx >= start && idx < end) ? '' : 'none';
    });
    // render pagination buttons
    renderPagination(pages);
    visibleCountEl.textContent = Math.min(perPage, total) + ' / ' + total;
  }

  function renderPagination(pages) {
    paginationWrap.innerHTML = '';
    if (pages <= 1) return;
    for (let i=1;i<=pages;i++){
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.textContent = i;
      if (i === currentPage) btn.classList.add('active');
      btn.addEventListener('click', ()=> {
        currentPage = i;
        // trigger search to re-paginate
        doSearch(norm(searchInput.value));
      });
      paginationWrap.appendChild(btn);
    }
  }

  // main search function
  function doSearch(rawValue) {
    const val = (rawValue||'').trim();
    const tokens = val === '' ? [] : val.toLowerCase().split(/\s+/).filter(Boolean);
    const regex = tokensToRegex(tokens);
    let visibleRows = [];
    rows.forEach(row => {
      // reset all td content to original (clear previous marks)
     row.querySelectorAll('td').forEach(td => {
  if (td.querySelector('img')) return; // SKIP PHOTO CELL
  td.innerHTML = escapeHtml(td.dataset.orig || td.textContent);
});


      if (rowMatches(row, tokens)) {
        // highlight matched tokens in each cell
        if (regex) {
  row.querySelectorAll('td').forEach(td => {
    if (td.querySelector('img')) return; // SKIP PHOTO CELL
    highlightCell(td, regex);
  });
}

        row.style.display = '';
        visibleRows.push(row);
      } else {
        row.style.display = 'none';
      }
    });

    // show/hide clear button
    if (val.length > 0) clearBtn.classList.add('visible'); else clearBtn.classList.remove('visible');

    // update counts and pagination
    totalCountEl.textContent = rows.length;
    // reset current page to 1 when search changes
    currentPage = 1;
    paginateRows(visibleRows);

    // if no result, show message row
    showNoResults(visibleRows.length === 0);
  }

  // show no results row
  function showNoResults(show) {
    let noRow = tbody.querySelector('.no-results');
    if (!noRow && show) {
      noRow = document.createElement('tr');
      noRow.className = 'no-results';
      noRow.innerHTML = `<td colspan="5" style="text-align:center;padding:18px;color:#666;">No results found.</td>`;
      tbody.appendChild(noRow);
    } else if (noRow && !show) {
      noRow.remove();
    }
  }

  // event listeners
  const debouncedSearch = debounce(e => doSearch(e.target.value), 200);
  searchInput.addEventListener('input', debouncedSearch);

  clearBtn.addEventListener('click', ()=> {
    searchInput.value = '';
    clearBtn.classList.remove('visible');
    doSearch('');
  });

  perPageSel.addEventListener('change', ()=> {
    // re-run search to re-paginate
    doSearch(norm(searchInput.value));
  });

  // keyboard: Esc to clear
  searchInput.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
      searchInput.value = '';
      doSearch('');
    }
  });

  // initial render: set counts and pagination
  function init() {
    totalCountEl.textContent = rows.length;
    // make sure we have data-orig for each td (if not provided)
    rows.forEach(r=> r.querySelectorAll('td').forEach(td=> { if(!td.dataset.orig) td.dataset.orig = td.textContent.trim(); }));
    doSearch(''); // show all
  }

  init();

})();
</script>













