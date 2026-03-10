/* ============================================================
   DIGI CLINICS - INITIAL SCHEMA
   Scope  : Master + Schedule + Registration
   DB     : digi_clinics
   Engine : PostgreSQL
   ============================================================ */


/* ============================================================
   MASTER PATIENT
   ============================================================ */

CREATE TABLE digi_patient (
    patient_id          BIGSERIAL PRIMARY KEY,
    medical_record_no   VARCHAR(30) UNIQUE,
    nik                 VARCHAR(20),
    family_card_no      VARCHAR(20),
    full_name           VARCHAR(150) NOT NULL,
    gender_code         VARCHAR(20),
    birth_place         VARCHAR(100),
    birth_date          DATE,
    blood_type_code     VARCHAR(10),
    religion_code       VARCHAR(20),
    marital_status_code VARCHAR(20),
    education_code      VARCHAR(20),
    occupation          VARCHAR(100),
    phone               VARCHAR(30),
    email               VARCHAR(100),
    address             TEXT,
    village             VARCHAR(100),
    district            VARCHAR(100),
    city                VARCHAR(100),
    province            VARCHAR(100),
    postal_code         VARCHAR(10),
    nationality         VARCHAR(50),
    is_active           CHAR(1) DEFAULT 'Y',
    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_patient_nik ON digi_patient(nik);



/* ============================================================
   PATIENT FAMILY RELATION
   ============================================================ */

CREATE TABLE digi_patient_relation (
    relation_id         BIGSERIAL PRIMARY KEY,
    patient_id          BIGINT NOT NULL,
    related_patient_id  BIGINT NOT NULL,
    relation_type_code  VARCHAR(20),
    is_primary_guardian CHAR(1) DEFAULT 'N'
);



/* ============================================================
   MASTER CLINIC UNIT / POLI
   ============================================================ */

CREATE TABLE digi_clinic_unit (
    unit_id     BIGSERIAL PRIMARY KEY,
    unit_code   VARCHAR(20) UNIQUE NOT NULL,
    unit_name   VARCHAR(100) NOT NULL,
    is_active   CHAR(1) DEFAULT 'Y'
);



/* ============================================================
   MASTER DOCTOR
   ============================================================ */

CREATE TABLE digi_doctor (
    doctor_id       BIGSERIAL PRIMARY KEY,
    doctor_code     VARCHAR(30) UNIQUE NOT NULL,
    full_name       VARCHAR(150) NOT NULL,
    gender_code     VARCHAR(20),
    specialization  VARCHAR(100),
    sip_number      VARCHAR(50),
    phone           VARCHAR(30),
    email           VARCHAR(100),
    is_active       CHAR(1) DEFAULT 'Y'
);



/* ============================================================
   DOCTOR ↔ USER RELATION (CROSS DATABASE SAFE)
   user_id refers to digi_platform.digi_user
   ============================================================ */

CREATE TABLE digi_doctor_user (
    doctor_user_id  BIGSERIAL PRIMARY KEY,
    doctor_id       BIGINT NOT NULL,
    user_id         BIGINT NOT NULL,
    is_primary      CHAR(1) DEFAULT 'Y'
);



/* ============================================================
   DOCTOR SCHEDULE
   ============================================================ */

CREATE TABLE digi_doctor_schedule (
    schedule_id    BIGSERIAL PRIMARY KEY,
    doctor_id      BIGINT NOT NULL,
    unit_id        BIGINT NOT NULL,
    schedule_date  DATE NOT NULL,
    start_time     TIME NOT NULL,
    end_time       TIME NOT NULL,
    quota          INTEGER DEFAULT 0,
    is_active      CHAR(1) DEFAULT 'Y'
);

CREATE INDEX idx_schedule_date ON digi_doctor_schedule(schedule_date);



/* ============================================================
   REGISTRATION / BOOKING
   ============================================================ */

CREATE TABLE digi_registration (
    registration_id    BIGSERIAL PRIMARY KEY,
    registration_no    VARCHAR(30) UNIQUE NOT NULL,
    registration_date  DATE NOT NULL,
    patient_id         BIGINT NOT NULL,
    unit_id            BIGINT NOT NULL,
    doctor_id          BIGINT NOT NULL,
    schedule_id        BIGINT NOT NULL,
    status             VARCHAR(20) DEFAULT 'BOOKED',
    created_by         BIGINT,
    created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_registration_date ON digi_registration(registration_date);



/* ============================================================
   END OF SCHEMA
   ============================================================ */
