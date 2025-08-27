<div class="modal fade" id="addScholarshipModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog">
        <form id="add-scholarship-form" method="POST" action="<?= BASE_URL ?>/api/scholarship">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-add"></i> Add Scholarship</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Scholarship Name -->
                        <div class="mb-3">
                            <label for="scholarship-name" class="form-label fw-bold">Scholarship Name <span class="text-danger">*</span></label>
                            <input type="text" name="scholarship-name" class="form-control" placeholder="Enter scholarship name">
                            <small id="scholarship-name-err" class="text-danger"></small>
                        </div>
                        <!-- Type: Academic / Non-Academic -->
                        <div class="mb-3 col-md-6">
                            <label for="scholarship-type" class="form-label fw-bold">Type <span class="text-danger">*</span></label>
                            <select name="scholarship-type" class="form-select">
                                <option value="Non-Academic">Non-Academic</option>
                                <option value="Academic">Academic</option>
                            </select>
                            <small id="scholarship-type-err" class="text-danger"></small>
                        </div>
                        <!-- Offer Type -->
                        <div class="mb-3 col-md-6">
                            <label for="scholarship-offer-type" class="form-label fw-bold">Offer Type <span class="text-danger">*</span></label>
                            <select name="scholarship-offer-type" class="form-select">
                                <option value="Public">Public</option>
                                <option value="Private">Private</option>
                            </select>
                            <small id="scholarship-offer-type-err" class="text-danger"></small>
                        </div>
                        <!-- Description -->
                        <div class="mb-3">
                            <label for="scholarship-description" class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                            <input type="text" name="scholarship-description" class="form-control" placeholder="Short description">
                            <small id="scholarship-description-err" class="text-danger"></small>
                        </div>

                        <!-- Details -->
                        <div class="mb-3">
                            <label for="scholarship-details" class="form-label fw-bold">Details</label>
                            <textarea name="scholarship-details" class="form-control" rows="3" placeholder="Additional details or notes"></textarea>
                            <small id="scholarship-details-err" class="text-danger"></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Requirements <span class="text-danger">*</span></label>
                            <div id="requirementsContainer">
                                <div class="mb-2 requirement-row">
                                    <input type="text" name="required_document[]" class="form-control" placeholder="Enter requirement">
                                    <small id="scholarship-requirement-err-0" class="text-danger"></small>
                                </div>
                            </div>
                            <button type="button" id="addRequirementBtn" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Requirement</button>
                            <small class="text-muted d-block mt-1">Click "Add Requirement" to insert more fields.</small>
                        </div>
                        <!-- Rules -->
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="renewable" name="renewable">
                                <label class="form-check-label" for="renewable">
                                    Renewable
                                    <small class="text-muted d-block mt-1">(Students can reapply for this scholarship in the next cycle if eligible)</small>
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="exclusive" name="exclusive">
                                <label class="form-check-label" for="exclusive">
                                    Exclusive Application
                                    <small class="text-muted d-block mt-1">(Students cannot apply to any other scholarship once they apply to this one)</small>
                                </label>
                            </div>
                        </div>
                        <!-- Deadline -->
                        <div class="mb-3 col-md-6">
                            <label for="scholarship-dealine" class="form-label fw-bold">Deadline <span class="text-danger">*</span></label>
                            <input type="date" name="scholarship-deadline" min="<?= date("Y-m-d") ?>" class="form-control">
                            <small id="scholarship-deadline-err" class="text-danger"></small>
                        </div>

                        <!-- Amount -->
                        <div class="mb-3 col-md-6">
                            <label for="scholarship-amount" class="form-label fw-bold">Amount <span class="text-danger">*</span></label>
                            <input type="text" name="scholarship-amount" class="form-control" step="0.01" placeholder="Enter amount in PHP">
                            <small id="scholarship-amount-err" class="text-danger"></small>
                        </div>

                        <!-- Sponsor -->
                        <div class="mb-3">
                            <label for="scholarship-sponsor" class="form-label fw-bold">Sponsor <span class="text-danger">*</span></label>
                            <input type="text" name="scholarship-sponsor" class="form-control" placeholder="Name of sponsor">
                            <small id="scholarship-sponsor-err" class="text-danger"></small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="addScholarship" class="btn btn-success"><i class="fas fa-plus-circle me-1"></i> Add Scholarship</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>