<?php require_once 'views/layout/header.php'; ?>

<style>
.panel-search {
    padding: 10px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 1rem;
    outline: none;
    transition: border-color 0.2s;
}
.panel-search:focus {
    border-color: #10B981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}
.page-btn {
    padding: 8px 14px;
    margin: 0 4px;
    border: 1px solid #e2e8f0;
    background: white;
    color: #475569;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.2s;
}
.page-btn:hover { background: #f8fafc; }
.page-btn.active {
    background: #10B981;
    color: white;
    border-color: #10B981;
}
.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-block;
}
.status-success { background: #fee2e2; color: #991b1b; }
.header-filter-inline {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #334155;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 500;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
    padding: 4px 24px 4px 8px;
    background-image: url('data:image/svg+xml;charset=US-ASCII,<svg width="10" height="10" viewBox="0 0 10 10" xmlns="http://www.w3.org/2000/svg"><path d="M1 3l4 4 4-4" stroke="%2364748b" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>');
    background-repeat: no-repeat;
    background-position: right 8px center;
    outline: none;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    margin-left: 8px;
    max-width: 130px;
    text-overflow: ellipsis;
    overflow: hidden;
    white-space: nowrap;
}
.header-filter-inline:hover {
    border-color: #94a3b8;
}
.header-filter-inline option {
    color: #1f2937;
}
</style>

<div style="max-width: 1400px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <a href="index.php?controller=admin&action=dashboard" style="color: #64748b; text-decoration: none; display: flex; align-items: center; gap: 8px; margin-bottom: 8px; font-size: 0.9rem; font-weight: 500;">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Quay lại Dashboard
            </a>
            <h2 style="font-size: 2rem; color: #1f2937; font-weight: bold; margin: 0;">Kiểm soát Danh sách Vé</h2>
        </div>
        <div style="display: flex; gap: 12px;">
            <input type="text" id="searchInput" class="panel-search" style="width: 300px;" placeholder="Tìm tên khách, mã ghế..." onkeyup="filterTable()">
        </div>
    </div>

    <!-- Data Table -->
    <div style="background: white; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #f3f4f6; overflow: hidden; margin-bottom: 20px;">
        <div style="overflow-x: auto;">
            <table id="dataTable" style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: linear-gradient(135deg, #10B981, #059669); color: white;">
                        <th style="padding: 16px; font-weight: 600; white-space: nowrap;">Mã Đơn</th>
                        <th style="padding: 16px; font-weight: 600; min-width: 150px;">Khách hàng</th>
                        <th style="padding: 16px; font-weight: 600; min-width: 200px;">
                            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 8px;">
                                <span>Sự kiện</span>
                                <select id="eventFilter" class="header-filter-inline" onchange="filterTable()" title="Lọc sự kiện">
                                    <option value="">Tất cả</option>
                                </select>
                            </div>
                        </th>
                        <th style="padding: 16px; font-weight: 600; text-align: center; white-space: nowrap;">Số vé</th>
                        <th style="padding: 16px; font-weight: 600; text-align: center; min-width: 180px;">
                            <div style="display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 8px;">
                                <span>Thanh toán</span>
                                <select id="paymentFilter" class="header-filter-inline" onchange="filterTable()" title="Lọc thanh toán">
                                    <option value="">Tất cả</option>
                                </select>
                            </div>
                        </th>
                        <th style="padding: 16px; font-weight: 600; text-align: center; white-space: nowrap;">Mã Ghế</th>
                        <th style="padding: 16px; font-weight: 600; text-align: center; min-width: 160px;">
                            <div style="display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 8px;">
                                <span>Trạng thái</span>
                                <select id="statusFilter" class="header-filter-inline" onchange="filterTable()" title="Lọc trạng thái">
                                    <option value="">Tất cả</option>
                                    <option value="Đã Check-in">Đã Check-in</option>
                                    <option value="Chưa Check-in">Chưa Check-in</option>
                                    <option value="Hết hạn">Hết hạn</option>
                                </select>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tickets)): ?>
                        <tr><td colspan="7" style="text-align: center; padding: 24px; color: #64748b;">Chưa có vé nào được bán</td></tr>
                    <?php else: ?>
                        <?php foreach($tickets as $ticket): ?>
                            <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" onmouseover="this.style.background='#f0fdf4'" onmouseout="this.style.background='white'">
                                <td style="padding: 16px; font-family: monospace; color: #94a3b8; font-size: 0.9rem;"><?= htmlspecialchars($ticket['order_code']) ?></td>
                                <td style="padding: 16px; font-weight: 500; color: #1e293b;"><?= htmlspecialchars($ticket['full_name']) ?></td>
                                <td style="padding: 16px; color: #475569; font-weight: 500;"><?= htmlspecialchars($ticket['title']) ?></td>
                                <td style="padding: 16px; text-align: center; font-weight: bold; color: #3B82F6;">
                                    <span style="background: #eff6ff; padding: 4px 12px; border-radius: 12px;"><?= $ticket['quantity'] ?? 1 ?></span>
                                </td>
                                <td style="padding: 16px; text-align: center; color: #64748b; font-weight: 500;">
                                    <?= htmlspecialchars($ticket['payment_method'] ?? 'N/A') ?>
                                </td>
                                <td style="padding: 16px; text-align: center;">
                                    <span style="font-weight: bold; color: #3b82f6; background: #eff6ff; padding: 4px 12px; border-radius: 8px; border: 1px solid #bfdbfe;">
                                        <?= htmlspecialchars($ticket['seat_number'] ?? 'N/A') ?>
                                    </span>
                                </td>
                                <td style="padding: 16px; text-align: center;">
                                    <?php 
                                        $is_expired = strtotime($ticket['event_date']) < time();
                                        if($ticket['status'] === 'checked_in'): 
                                    ?>
                                        <span class="status-badge status-checked">Đã Check-in</span>
                                    <?php elseif($is_expired): ?>
                                        <span class="status-badge" style="background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1;">Hết hạn</span>
                                    <?php else: ?>
                                        <span class="status-badge status-success">Chưa Check-in</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pagination -->
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div style="color: #64748b; font-size: 0.95rem;">
            Hiển thị <span id="showingCount" style="font-weight: 600; color: #1e293b;">0</span> kết quả
        </div>
        <div id="pagination" style="display: flex;"></div>
    </div>
</div>

<script>
const rowsPerPage = 15;
let currentPage = 1;
let filteredRows = [];

function initPagination() {
    const table = document.getElementById("dataTable");
    const tbody = table.getElementsByTagName("tbody")[0];
    if(!tbody) return;
    const trs = tbody.getElementsByTagName("tr");
    
    const eventSet = new Set();
    const paymentSet = new Set();

    for(let i=0; i<trs.length; i++) {
        if(trs[i].children.length > 1) { 
            eventSet.add(trs[i].children[2].innerText.trim());
            paymentSet.add(trs[i].children[4].innerText.trim());
        }
    }

    const eventSelect = document.getElementById("eventFilter");
    eventSet.forEach(val => {
        if(val) eventSelect.appendChild(new Option(val, val));
    });

    const paymentSelect = document.getElementById("paymentFilter");
    paymentSet.forEach(val => {
        if(val) paymentSelect.appendChild(new Option(val, val));
    });
    
    filterTable();
}

function filterTable() {
    const searchInput = document.getElementById("searchInput").value.toLowerCase();
    const eventFilter = document.getElementById("eventFilter").value;
    const paymentFilter = document.getElementById("paymentFilter").value;
    const statusFilter = document.getElementById("statusFilter").value;
    
    const table = document.getElementById("dataTable");
    const tbody = table.getElementsByTagName("tbody")[0];
    if(!tbody) return;
    const trs = Array.from(tbody.getElementsByTagName("tr"));
    
    filteredRows = [];
    
    trs.forEach(tr => {
        if(tr.children.length === 1) return; 
        const eventName = tr.children[2].innerText.trim();
        const paymentName = tr.children[4].innerText.trim();
        const statusName = tr.children[6].innerText.trim();

        let matchEvent = (eventFilter === "" || eventName === eventFilter);
        let matchPayment = (paymentFilter === "" || paymentName === paymentFilter);
        let matchStatus = (statusFilter === "" || statusName === statusFilter);
        
        let matchSearch = false;
        if(searchInput === "") {
            matchSearch = true;
        } else {
            for(let j=0; j<tr.children.length; j++) {
                if(tr.children[j].innerText.toLowerCase().includes(searchInput)) {
                    matchSearch = true;
                    break;
                }
            }
        }
        
        if(matchEvent && matchPayment && matchStatus && matchSearch) {
            filteredRows.push(tr);
        } else {
            tr.style.display = "none";
        }
    });
    
    document.getElementById("showingCount").innerText = filteredRows.length;
    currentPage = 1;
    renderPagination();
}

function renderPagination() {
    const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
    const paginationContainer = document.getElementById("pagination");
    paginationContainer.innerHTML = "";
    
    if(totalPages <= 1) {
        showPage();
        return;
    }
    
    for(let i=1; i<=totalPages; i++) {
        let btn = document.createElement("button");
        btn.innerText = i;
        btn.className = "page-btn" + (i === currentPage ? " active" : "");
        btn.onclick = function() {
            currentPage = i;
            renderPagination();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        };
        paginationContainer.appendChild(btn);
    }
    showPage();
}

function showPage() {
    const startIndex = (currentPage - 1) * rowsPerPage;
    const endIndex = startIndex + rowsPerPage;
    
    filteredRows.forEach((tr, index) => {
        if(index >= startIndex && index < endIndex) {
            tr.style.display = "";
        } else {
            tr.style.display = "none";
        }
    });
}

document.addEventListener("DOMContentLoaded", initPagination);
</script>

<?php require_once 'views/layout/footer.php'; ?>
