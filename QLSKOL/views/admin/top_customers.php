<?php require_once 'views/layout/header.php'; ?>

<style>
.panel-search {
    padding: 10px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 1rem;
    outline: none;
    width: 300px;
    transition: border-color 0.2s;
}
.panel-search:focus {
    border-color: #EC4899;
    box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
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
    background: #EC4899;
    color: white;
    border-color: #EC4899;
}
.rank-badge {
    width: 40px; height: 40px; 
    border-radius: 50%; 
    display: flex; align-items: center; justify-content: center; 
    font-weight: bold; color: white; 
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    font-size: 1.1rem;
}
</style>

<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <a href="index.php?controller=admin&action=dashboard" style="color: #64748b; text-decoration: none; display: flex; align-items: center; gap: 8px; margin-bottom: 8px; font-size: 0.9rem; font-weight: 500;">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Quay lại Dashboard
            </a>
            <h2 style="font-size: 2rem; color: #1f2937; font-weight: bold; margin: 0;">Bảng xếp hạng VIP</h2>
        </div>
        <div>
            <input type="text" id="searchInput" class="panel-search" placeholder="Tìm kiếm tên, email khách hàng..." onkeyup="filterTable()">
        </div>
    </div>

    <!-- Data Table -->
    <div style="background: white; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #f3f4f6; overflow: hidden; margin-bottom: 20px;">
        <div style="overflow-x: auto;">
            <table id="dataTable" style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: linear-gradient(135deg, #EC4899, #DB2777); color: white;">
                        <th style="padding: 16px; font-weight: 600; text-align: center; width: 80px;">Hạng</th>
                        <th style="padding: 16px; font-weight: 600;">Khách hàng</th>
                        <th style="padding: 16px; font-weight: 600;">Email liên hệ</th>
                        <th style="padding: 16px; font-weight: 600; text-align: center;">Số lượng vé</th>
                        <th style="padding: 16px; font-weight: 600; text-align: right;">Tổng chi tiêu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($customers)): ?>
                        <tr><td colspan="5" style="text-align: center; padding: 24px; color: #64748b;">Chưa có dữ liệu khách hàng</td></tr>
                    <?php else: ?>
                        <?php foreach($customers as $index => $customer): ?>
                            <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" onmouseover="this.style.background='#fcf8fa'" onmouseout="this.style.background='white'">
                                <td style="padding: 16px; display: flex; justify-content: center;">
                                    <div class="rank-badge" style="background: <?= $index === 0 ? '#F59E0B' : ($index === 1 ? '#94A3B8' : ($index === 2 ? '#B45309' : '#cbd5e1')) ?>;">
                                        #<?= $index + 1 ?>
                                    </div>
                                </td>
                                <td style="padding: 16px; font-weight: 600; color: #1e293b; font-size: 1.1rem;"><?= htmlspecialchars($customer['full_name']) ?></td>
                                <td style="padding: 16px; color: #475569;"><?= htmlspecialchars($customer['email']) ?></td>
                                <td style="padding: 16px; text-align: center; font-weight: 500; color: #64748b;">
                                    <span style="background: #f1f5f9; padding: 4px 12px; border-radius: 12px;"><?= $customer['total_tickets'] ?> vé</span>
                                </td>
                                <td style="padding: 16px; text-align: right; font-weight: bold; color: #DB2777; font-size: 1.1rem;"><?= number_format($customer['total_spent']) ?> đ</td>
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
    filterTable();
}

function filterTable() {
    const searchInput = document.getElementById("searchInput").value.toLowerCase();
    const table = document.getElementById("dataTable");
    const tbody = table.getElementsByTagName("tbody")[0];
    if(!tbody) return;
    const trs = Array.from(tbody.getElementsByTagName("tr"));
    
    filteredRows = [];
    
    trs.forEach(tr => {
        if(tr.children.length === 1) return; 
        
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
        
        if(matchSearch) {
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
