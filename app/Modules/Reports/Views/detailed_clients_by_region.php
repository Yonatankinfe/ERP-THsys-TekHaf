<h2>Detailed Client Data by Region</h2>
<table class="table">
    <thead>
        <tr>
            <th>Client ID</th>
            <th>Client Name</th>
            <th>Email</th>
            <th>Region</th>
            <th>Joined Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($detailedClientsByRegion as $client): ?>
            <tr>
                <td><?= esc($client['id']) ?></td>
                <td><?= esc($client['client_name']) ?></td>
                <td><?= esc($client['email']) ?></td>
                <td><?= esc($client['region_name']) ?></td>
                <td><?= esc($client['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
