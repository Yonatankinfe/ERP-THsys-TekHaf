<h2>Clients by Region</h2>
<table class="table">
    <thead>
        <tr>
            <th>Region</th>
            <th>Number of Clients</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clientsByRegion as $row): ?>
            <tr>
                <td><?= esc($row['region_name']) ?></td>
                <td><?= esc($row['client_count']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
