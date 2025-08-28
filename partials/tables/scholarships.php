<table class="table table-striped table-hover" id="scholarshipTable">
    <thead class="table-light text-center">
        <tr>
            <th>Type</th>
            <th>Scholarship Name</th>
            <th>Description</th>
            <th>Requirements</th>
            <th>Deadline</th>
            <th>Amount</th>
            <th>Sponsor</th>
            <?php if ($is_head_admin): ?>
                <th>Campus</th>
            <?php endif ?>
            <th>Offer</th>
            <th>Status</th>
            <?php if (!$is_head_admin): ?>
                <th>Action</th>
            <?php endif ?>
        </tr>
    </thead>
    <tbody id="scholarshipBody">
        <?php foreach ($scholarships as $row): ?>
            <tr>
                <td><?= $row['Type'] ?></td>
                <td>
                    <a href="javascript:void(0)"
                        class="dropdown-item editBtn text-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#viewScholarshipModal"
                        data-id="<?= $row['ID'] ?>"
                        data-type="<?= $row['Type'] ?>"
                        data-name="<?= htmlspecialchars($row['Scholarship_type'], ENT_QUOTES) ?>"
                        data-description="<?= htmlspecialchars($row['Scholarship_description'], ENT_QUOTES) ?>"
                        data-details="<?= htmlspecialchars($row['Details'], ENT_QUOTES) ?>"
                        data-deadline="<?= date("m/d/Y", strtotime($row['Deadline'])) ?>"
                        data-amount="<?= $row['Amount'] ?>"
                        data-renewable="<?= $row['Renewable'] ?>"
                        data-exclusive="<?= $row['Exclusive'] ?>"
                        data-sponsor="<?= htmlspecialchars($row['Sponsor'], ENT_QUOTES) ?>"
                        data-offer="<?= $row['Offer_Type'] ?>"
                        data-requirements="<?= htmlspecialchars($row['required_document'], ENT_QUOTES) ?>">
                        <?= htmlspecialchars($row['Scholarship_type'] ?? '-') ?>
                    </a>
                </td>
                <td><?= htmlspecialchars($row['Scholarship_description'] ?? '-') ?></td>
                <td>
                    <ul class="ps-3">
                        <?php foreach (explode("|", $row['required_document']) as $req): ?>
                            <li><?= htmlspecialchars($req) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </td>

                <td><?= date("M j, Y", strtotime($row['Deadline'])) ?></td>
                <td><?= number_format($row['Amount'], 2) ?></td>
                <td><?= htmlspecialchars($row['Sponsor'] ?? '-') ?></td>
                <?php if ($is_head_admin): ?>
                    <td><?= $row['Campus'] ?? 'Uniwide' ?></td>
                <?php endif ?>
                <td><?= $row['Offer_Type'] ?></td>
                <td class="text-center">
                    <?php if ($row['Status'] === 'Active'): ?>
                        <span class="badge bg-success">Active</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Inactive</span>
                    <?php endif; ?>
                </td>

                <?php if (!$is_head_admin): ?>
                    <td class="text-center">
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                                Actions
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <!-- Edit -->
                                <li>
                                    <a href="#"
                                        class="dropdown-item editBtn text-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editScholarshipModal"
                                        data-id="<?= $row['ID'] ?>"
                                        data-type="<?= $row['Type'] ?>"
                                        data-name="<?= htmlspecialchars($row['Scholarship_type'], ENT_QUOTES) ?>"
                                        data-description="<?= htmlspecialchars($row['Scholarship_description'], ENT_QUOTES) ?>"
                                        data-details="<?= htmlspecialchars($row['Details'], ENT_QUOTES) ?>"
                                        data-deadline="<?= $row['Deadline'] ?>"
                                        data-amount="<?= $row['Amount'] ?>"
                                        data-renewable="<?= $row['Renewable'] ?>"
                                        data-exclusive="<?= $row['Exclusive'] ?>"
                                        data-sponsor="<?= htmlspecialchars($row['Sponsor'], ENT_QUOTES) ?>"
                                        data-offer="<?= $row['Offer_Type'] ?>"
                                        data-requirements="<?= htmlspecialchars($row['required_document'], ENT_QUOTES) ?>">
                                        <i class="fas fa-edit me-2 text-primary"></i>Edit
                                    </a>
                                </li>

                                <!-- Activate/Deactivate -->
                                <li>
                                    <?php if ($row['Status'] === 'Active'): ?>
                                        <a href="javascript:void(0)" class="dropdown-item toggleStatusBtn" data-id="<?= $row['ID'] ?>" data-status="Deactivate">
                                            <i class="fas fa-ban me-2"></i>Deactivate
                                        </a>
                                    <?php else: ?>
                                        <a href="javascript:void(0)" class="dropdown-item toggleStatusBtn text-success" data-id="<?= $row['ID'] ?>" data-status="Activate">
                                            <i class="fas fa-check me-2 text-success"></i>Activate
                                        </a>
                                    <?php endif; ?>
                                </li>
                                <!-- Delete -->
                                <li>
                                    <a href="#" class="dropdown-item delete-btn btn text-danger" data-id="<?= $row['ID'] ?>">
                                        <i class="fas fa-trash-alt me-2 text-danger"></i>Delete
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>