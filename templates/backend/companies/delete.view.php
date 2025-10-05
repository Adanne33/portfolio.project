<h1>Delete Company</h1>

<p>Are you sure you want to delete the company <strong><?= htmlspecialchars($company['name']) ?></strong>?</p>

<form action="/companies/<?= $company['id'] ?>/delete" method="POST">
    <button type="submit" class="btn-delete">Yes, Delete</button>
    <a href="/companies" class="btn-cancel">Cancel</a>
</form>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f8;
    display: flex;
    justify-content: center;
    padding-top: 50px;
}

form {
    background: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
}

.btn-delete {
    background-color: #ef4444;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-right: 10px;
}

.btn-delete:hover {
    background-color: #dc2626;
}

.btn-cancel {
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    background-color: #6b7280;
    color: white;
}

.btn-cancel:hover {
    background-color: #4b5563;
}
</style>

