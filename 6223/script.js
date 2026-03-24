
let transactions = [];


async function fetchTransactions() {
    try {
        const res = await fetch("fetch_transactions.php");
        transactions = await res.json();
        renderTransactions();   
        updateDashboard();     
    } catch (err) {
        console.error("Failed to fetch transactions:", err);
    }
}


function renderTransactions(filterType = "all", searchText = "") {
    const transactionList = document.getElementById("transaction-list");
    if (!transactionList) return;

    transactionList.innerHTML = "";

    const filtered = transactions.filter(t => {
        const matchesType = filterType === "all" || t.type === filterType;
        const matchesSearch = t.description.toLowerCase().includes(searchText.toLowerCase());
        return matchesType && matchesSearch;
    });

    if (filtered.length === 0) {
        transactionList.innerHTML = `<tr><td colspan="5" style="text-align:center; color:#888;">No transactions found</td></tr>`;
        return;
    }

    let runningBalance = 0;
    filtered.forEach(t => {
        runningBalance += t.type === "income" ? parseFloat(t.amount) : -parseFloat(t.amount);
        const row = document.createElement("tr");
        row.innerHTML = `
            <td>${t.date}</td>
            <td>${t.description}</td>
            <td class="${t.type}">${t.type}</td>
            <td class="${t.type}">$${parseFloat(t.amount).toFixed(2)}</td>
            <td>$${runningBalance.toFixed(2)}</td>
        `;
        transactionList.appendChild(row);
    });
}


function updateDashboard() {
    const incomeEl = document.getElementById("income");
    const expensesEl = document.getElementById("expenses");
    const savingsEl = document.getElementById("savings");

    const income = transactions.filter(t => t.type === "income").reduce((a,b)=>a+parseFloat(b.amount),0);
    const expenses = transactions.filter(t => t.type === "expense").reduce((a,b)=>a+parseFloat(b.amount),0);
    const savings = income - expenses;

    if(incomeEl) incomeEl.textContent = `$${income.toFixed(2)}`;
    if(expensesEl) expensesEl.textContent = `$${expenses.toFixed(2)}`;
    if(savingsEl) savingsEl.textContent = `$${savings.toFixed(2)}`;
}


document.getElementById("transaction-form")?.addEventListener("submit", e => {
    e.preventDefault();

    const formData = new FormData();
    formData.append("description", document.querySelector("[name='description']").value);
    formData.append("amount", document.querySelector("[name='amount']").value);
    formData.append("type", document.querySelector("[name='type']").value);

    fetch("add_transaction.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        alert("Transaction added successfully!");
        fetchTransactions();
        document.getElementById("transaction-form").reset();
    });
});


document.getElementById("filter-type")?.addEventListener("change", e => {
    renderTransactions(e.target.value, document.getElementById("search").value);
});
document.getElementById("search")?.addEventListener("input", e => {
    renderTransactions(document.getElementById("filter-type").value, e.target.value);
});


document.addEventListener("DOMContentLoaded", () => {
    fetchTransactions();
});

document.getElementById("toggleSidebar")?.addEventListener("click", () => {
    const sidebar = document.querySelector(".sidebar");
    sidebar.classList.toggle("hidden");
});