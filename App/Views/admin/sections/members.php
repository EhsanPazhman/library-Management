<?php include __DIR__ . '/../layout/all.php'; ?>
<section id="members-section" class="content-section">
<?php include __DIR__ . '/../../errors/flash-errors.php'; ?>
    <div class="section-header">
        <h2 class="section-title">Library Members</h2>
        <a href="#add-member-modal" class="add-button">Add Member</a>
    </div>
    <div class="members-list">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Name & Family</th>
                        <th>Role</th>
                        <th>Email</th>
                        <th>Number</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($members)):
                        foreach ($members as $member):
                    ?>
                            <tr>
                                <td><?= $member->first_name . ' ' . $member->last_name ?></td>
                                <td><?= $member->role ?></td>
                                <td><?= $member->email ?></td>
                                <td><?= $member->phone_number ?></td>
                                <td><?= $member->status ?></td>
                                <td class="actions">
                                    <a href="#edit-member-modal" class="action-btn edit"
                                        data-id="<?= $member->user_id ?>"
                                        data-first-name="<?= htmlspecialchars($member->first_name, ENT_QUOTES, 'UTF-8') ?>"
                                        data-last-name="<?= htmlspecialchars($member->last_name, ENT_QUOTES, 'UTF-8') ?>"
                                        data-email="<?= htmlspecialchars($member->email, ENT_QUOTES, 'UTF-8') ?>"
                                        data-phone="<?= htmlspecialchars($member->phone_number, ENT_QUOTES, 'UTF-8') ?>"
                                        data-role="<?= htmlspecialchars($member->role, ENT_QUOTES, 'UTF-8') ?>">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="delete/member/<?= $member->user_id ?>" method="POST">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                </form>
                                </td>
                            </tr>
                    <?php endforeach;
                    endif;
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<!-- Add Member Modal -->
<?php include __DIR__ . "/../modals/add_member.php"; ?>
<?php include __DIR__ . "/../modals/edit_member.php"; ?>