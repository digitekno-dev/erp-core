<div data-form-header>
  <div class="card mb-3">
    <div class="card-header">
      <h5 class="mb-0">Master Pasien</h5>
    </div>

    <?= form_hidden('digi_patient_id', $patient['digi_patient_id'] ?? '') ?>
    <?= form_hidden('mode', $mode ?? 'new') ?>

    <div class="card-body">
      <div class="row">

        <!-- ROW 1 -->
        <div class="col-md-4">
          <?= form_group('No. Rekam Medis',
            form_input([
              'name' => 'medical_record_no',
              'class' => 'form-control',
              'value' => $patient['medical_record_no'] ?? ''
            ])
          ) ?>
        </div>

        <div class="col-md-4">
          <?= form_group('NIK',
            form_input([
              'name' => 'nik',
              'class' => 'form-control',
              'value' => $patient['nik'] ?? ''
            ])
          ) ?>
        </div>

        <div class="col-md-4">
          <?= form_group('No. KK',
            form_input([
              'name' => 'family_card_no',
              'class' => 'form-control',
              'value' => $patient['family_card_no'] ?? ''
            ])
          ) ?>
        </div>

        <!-- ROW 2 -->
        <div class="col-md-4">
          <?= form_group('Nama Lengkap',
            form_input([
              'name' => 'full_name',
              'class' => 'form-control validate-field',
              'data-required' => true,
              'value' => $patient['full_name'] ?? ''
            ])
          ) ?>
        </div>

        <div class="col-md-4">
          <?= form_group('Tempat Lahir',
            form_input([
              'name' => 'birth_place',
              'class' => 'form-control',
              'value' => $patient['birth_place'] ?? ''
            ])
          ) ?>
        </div>

        <div class="col-md-4">
          <?= form_group('Tanggal Lahir',
            form_input([
              'name' => 'birth_date',
              'type' => 'date',
              'class' => 'form-control',
              'value' => $patient['birth_date'] ?? ''
            ])
          ) ?>
        </div>

        <!-- ROW 3 -->
        <div class="col-md-4">
          <?= form_group('Jenis Kelamin',
            form_dropdown(
              'gender_code',
              $genders ?? [],
              $patient['gender_code'] ?? '',
              ['class' => 'form-select']
            )
          ) ?>
        </div>

        <div class="col-md-4">
          <?= form_group('Golongan Darah',
            form_dropdown(
              'blood_type_code',
              $blood_types ?? [],
              $patient['blood_type_code'] ?? '',
              ['class' => 'form-select']
            )
          ) ?>
        </div>

        <div class="col-md-4">
          <?= form_group('Agama',
            form_dropdown(
              'religion_code',
              $religions ?? [],
              $patient['religion_code'] ?? '',
              ['class' => 'form-select']
            )
          ) ?>
        </div>

        <!-- ROW 4 -->
        <div class="col-md-4">
          <?= form_group('Status Perkawinan',
            form_dropdown(
              'marital_status_code',
              $marital_statuses ?? [],
              $patient['marital_status_code'] ?? '',
              ['class' => 'form-select']
            )
          ) ?>
        </div>

        <div class="col-md-4">
          <?= form_group('Pendidikan',
            form_dropdown(
              'education_code',
              $educations ?? [],
              $patient['education_code'] ?? '',
              ['class' => 'form-select']
            )
          ) ?>
        </div>

        <div class="col-md-4">
          <?= form_group('Pekerjaan',
            form_input([
              'name' => 'occupation',
              'class' => 'form-control',
              'value' => $patient['occupation'] ?? ''
            ])
          ) ?>
        </div>

        <!-- ROW 5 -->
        <div class="col-md-4">
          <?= form_group('Phone',
            form_input([
              'name' => 'phone',
              'class' => 'form-control',
              'value' => $patient['phone'] ?? ''
            ])
          ) ?>
        </div>

        <div class="col-md-4">
          <?= form_group('Email',
            form_input([
              'name' => 'email',
              'type' => 'email',
              'class' => 'form-control',
              'value' => $patient['email'] ?? ''
            ])
          ) ?>
        </div>

        <div class="col-md-4">
          <?= form_group('Alamat',
            form_textarea([
              'name' => 'address',
              'class' => 'form-control',
              'rows' => 2,
              'value' => $patient['address'] ?? ''
            ])
          ) ?>
        </div>

        <!-- ROW 6 -->
        <div class="col-md-4">
          <?= form_group('Kota / Kabupaten',
            form_input([
              'name' => 'city',
              'class' => 'form-control',
              'value' => $patient['city'] ?? ''
            ])
          ) ?>
        </div>

        <div class="col-md-4">
          <?= form_group('Provinsi',
            form_input([
              'name' => 'province',
              'class' => 'form-control',
              'value' => $patient['province'] ?? ''
            ])
          ) ?>
        </div>

        <div class="col-md-4">
          <?= form_group('Kode Pos',
            form_input([
              'name' => 'postal_code',
              'class' => 'form-control',
              'value' => $patient['postal_code'] ?? ''
            ])
          ) ?>
        </div>

        <!-- ROW 7 : STANDARD -->
        <div class="col-md-4">
          <?= form_group('Status',
            form_dropdown(
              'is_active',
              ['Y' => 'Active', 'N' => 'Inactive'],
              $patient['is_active'] ?? 'Y',
              ['class' => 'form-select']
            )
          ) ?>
        </div>

        <div class="col-md-4">
          <?= form_group('Created Date',
            form_input([
              'class' => 'form-control',
              'value' => $patient['created_at'] ?? date('Y-m-d H:i:s'),
              'readonly' => true
            ])
          ) ?>
        </div>

        <div class="col-md-4">
          <?= form_group('Created By',
            form_input([
              'class' => 'form-control',
              'value' => $patient['created_user_id'] ?? session('username'),
              'readonly' => true
            ])
          ) ?>
        </div>

      </div>
    </div>
  </div>
</div>

<div class="erp-toolbar"
     data-mode="form"
     data-module="clinic_patient"
     data-privs="<?= $privs ?>"
     data-actions='{
        "new":"clinic/patient/add"
     }'>
</div>
