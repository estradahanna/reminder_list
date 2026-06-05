<?php $__env->startSection('title', 'My Reminders'); ?>
<?php $__env->startSection('page-title', 'My Reminders'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-bell-fill me-2 text-primary"></i>My Reminders</span>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addReminderModal">
            <i class="bi bi-plus-lg me-1"></i>Add Reminder
        </button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Remind At</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $reminders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reminder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td class="fw-600"><?php echo e($reminder->title); ?></td>
                        <td class="text-muted small"><?php echo e(Str::limit($reminder->description, 40, '...') ?: '—'); ?></td>
                        <td class="small">
                            <i class="bi bi-clock me-1 text-muted"></i>
                            <?php echo e($reminder->remind_at->format('M d, Y h:i A')); ?>

                        </td>
                        <td>
                            <span class="badge bg-<?php echo e($reminder->priority_badge); ?>"><?php echo e($reminder->priority); ?></span>
                        </td>
                        <td>
                            <span class="badge bg-<?php echo e($reminder->status_badge); ?>"><?php echo e($reminder->status); ?></span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-warning me-1 btn-edit"
                                data-id="<?php echo e($reminder->id); ?>"
                                data-title="<?php echo e($reminder->title); ?>"
                                data-description="<?php echo e($reminder->description); ?>"
                                data-remind_at="<?php echo e($reminder->remind_at->format('Y-m-d\TH:i')); ?>"
                                data-priority="<?php echo e($reminder->priority); ?>"
                                data-status="<?php echo e($reminder->status); ?>"
                                data-bs-toggle="modal" data-bs-target="#editReminderModal">
                                <i class="bi bi-pencil-fill"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger btn-delete"
                                data-id="<?php echo e($reminder->id); ?>"
                                data-title="<?php echo e($reminder->title); ?>"
                                data-bs-toggle="modal" data-bs-target="#deleteReminderModal">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-bell-slash fs-2 d-block mb-2"></i>No reminders yet. Add one!
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($reminders->hasPages()): ?>
        <div class="p-3"><?php echo e($reminders->links()); ?></div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Reminder Modal -->
<div class="modal fade" id="addReminderModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="<?php echo e(route('reminders.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-bell-plus-fill me-2"></i>Add New Reminder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-600">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="Reminder title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Optional details..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Remind At <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="remind_at" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Priority <span class="text-danger">*</span></label>
                        <select name="priority" class="form-select" required>
                            <option value="Low">Low</option>
                            <option value="Medium" selected>Medium</option>
                            <option value="High">High</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Save Reminder</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Reminder Modal -->
<div class="modal fade" id="editReminderModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" id="editReminderForm">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-fill me-2"></i>Edit Reminder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-600">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="edit_title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Description</label>
                        <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Remind At <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="remind_at" id="edit_remind_at" class="form-control" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-600">Priority</label>
                            <select name="priority" id="edit_priority" class="form-select">
                                <option value="Low">Low</option>
                                <option value="Medium">Medium</option>
                                <option value="High">High</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-600">Status</label>
                            <select name="status" id="edit_status" class="form-select">
                                <option value="Pending">Pending</option>
                                <option value="Done">Done</option>
                                <option value="Overdue">Overdue</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning"><i class="bi bi-save me-1"></i>Update</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteReminderModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <form method="POST" id="deleteReminderForm">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-danger"><i class="bi bi-trash-fill me-2"></i>Delete Reminder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <i class="bi bi-exclamation-triangle-fill text-warning fs-1"></i>
                    <p class="mt-2">Delete <strong id="delete_title"></strong>?</p>
                    <p class="text-muted small">This cannot be undone.</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash me-1"></i>Delete</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            document.getElementById('edit_title').value       = this.dataset.title;
            document.getElementById('edit_description').value = this.dataset.description;
            document.getElementById('edit_remind_at').value   = this.dataset.remind_at;
            document.getElementById('edit_priority').value    = this.dataset.priority;
            document.getElementById('edit_status').value      = this.dataset.status;
            document.getElementById('editReminderForm').action = `/reminders/${id}`;
        });
    });

    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('delete_title').textContent = this.dataset.title;
            document.getElementById('deleteReminderForm').action = `/reminders/${this.dataset.id}`;
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\reminder-list-complete\resources\views/reminders/index.blade.php ENDPATH**/ ?>