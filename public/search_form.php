<form action="search_results.php" method="GET">
    <label for="location">الموقع:</label>
    <input type="text" name="location" placeholder="الموقع">
<br>
    <label for="min_salary">الحد الأدنى للراتب:</label>
    <input type="number" name="min_salary" placeholder="الحد الأدنى للراتب">
<br>
    <label for="max_salary">الحد الأقصى للراتب:</label>
    <input type="number" name="max_salary" placeholder="الحد الأقصى للراتب">
<br>
    <label for="type">نوع الوظيفة:</label>
    <select name="type">
        <option value="">-- اختر نوع الوظيفة --</option>
        <option value="Full-time">دوام كامل</option>
        <option value="Part-time">دوام جزئي</option>
        <option value="Freelance">مستقل</option>
    </select>
<br>
    <button type="submit">بحث</button>
</form>
