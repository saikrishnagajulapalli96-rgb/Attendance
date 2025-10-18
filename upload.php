<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Students</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Upload Student Data</h2>

    <div class="mb-4">
        <label for="excelFile" class="form-label">Upload Excel File</label>
        <input type="file" class="form-control" id="excelFile" accept=".xlsx, .xls">
        <div class="form-text">Columns: RollNo, Name, Class, Section</div>
    </div>

    <button class="btn btn-primary" id="uploadBtn">Upload & Save to Server</button>
</div>

<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
<script>
document.getElementById('uploadBtn').addEventListener('click', () => {
    const fileInput = document.getElementById('excelFile');
    if(fileInput.files.length === 0){ alert('Select an Excel file'); return; }

    const file = fileInput.files[0];
    const reader = new FileReader();

    reader.onload = (e) => {
        const data = e.target.result;
        const workbook = XLSX.read(data, { type: 'binary' });
        const firstSheet = workbook.SheetNames[0];
        const worksheet = workbook.Sheets[firstSheet];
        const students = XLSX.utils.sheet_to_json(worksheet);

        // Send JSON to PHP to save
        fetch('save_students.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(students)
        })
        .then(res => res.text())
        .then(msg => alert(msg))
        .catch(err => alert('Error saving students.json'));
    };

    reader.readAsBinaryString(file);
});
</script>
</body>
</html>
