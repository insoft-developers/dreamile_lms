
<div class="modal fade" id="modal-add" tabindex="-1" role="dialog"
    aria-labelledby="modalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <form id="form-add" method="POST" enctype="multipart/form-data">

                {{ csrf_field() }}
                {{ method_field('POST') }}

                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">
                        Add Teacher
                    </h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="id" name="id">

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control"
                                    id="name" name="name"
                                    placeholder="Full Name" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Email Login</label>
                                <input type="email" class="form-control"
                                    id="email" name="email"
                                    placeholder="Email" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control"
                                    id="password" name="password"
                                    placeholder="Password">
                                <small class="text-muted">
                                    Kosongkan jika tidak ingin mengubah password saat edit.
                                </small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Phone / WhatsApp</label>
                                <input type="text" class="form-control"
                                    id="phone_number" name="phone_number"
                                    placeholder="628123456789">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">NIP</label>
                                <input type="text" class="form-control"
                                    id="nip" name="nip"
                                    placeholder="Nomor Induk Pengajar">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Specialization</label>
                                <input type="text" class="form-control"
                                    id="specialization" name="specialization"
                                    placeholder="Bidang Keahlian">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Education</label>
                                <input type="text" class="form-control"
                                    id="education" name="education"
                                    placeholder="Pendidikan Terakhir">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Profile Photo</label>
                                <input type="file" class="form-control"
                                    id="photo_profile" name="photo_profile"
                                    accept=".jpg,.jpeg,.png">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Biography</label>
                                <textarea class="form-control"
                                    id="bio" name="bio"
                                    rows="4"
                                    placeholder="Teacher biography..."></textarea>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Close
                    </button>

                    <button id="btn-save-data" type="submit"
                        class="btn btn-primary">
                        Save
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
