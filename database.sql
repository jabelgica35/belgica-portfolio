-- =========================================================
--  Dynamic Portfolio Website - Supabase (PostgreSQL) schema
--  Run this whole file once in Supabase: SQL Editor -> New query -> Run.
--  Everything is created inside a schema named portfolio_db.
-- =========================================================

CREATE SCHEMA IF NOT EXISTS portfolio_db;
SET search_path TO portfolio_db;

-- ---------- users (admin access control) ----------
CREATE TABLE IF NOT EXISTS users (
  id         INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  username   VARCHAR(50)  NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,           -- stores password_hash() output
  created_at TIMESTAMPTZ  NOT NULL DEFAULT now()
);

-- ---------- personal_info (single record) ----------
CREATE TABLE IF NOT EXISTS personal_info (
  id            INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  full_name     VARCHAR(100) NOT NULL,
  title         VARCHAR(150) NOT NULL,
  bio           TEXT,
  email         VARCHAR(100),
  phone         VARCHAR(30),
  address       VARCHAR(200),
  profile_image VARCHAR(255),
  github_url    VARCHAR(255),
  linkedin_url  VARCHAR(255),
  facebook_url  VARCHAR(255),
  updated_at    TIMESTAMPTZ NOT NULL DEFAULT now()
);

-- ---------- skills ----------
CREATE TABLE IF NOT EXISTS skills (
  id          INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  skill_name  VARCHAR(100) NOT NULL,
  category    VARCHAR(50)  NOT NULL DEFAULT 'General',
  proficiency SMALLINT     NOT NULL CHECK (proficiency BETWEEN 1 AND 100),
  created_at  TIMESTAMPTZ  NOT NULL DEFAULT now()
);

-- ---------- projects ----------
CREATE TABLE IF NOT EXISTS projects (
  id          INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  title       VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  tech_stack  VARCHAR(255),
  project_url VARCHAR(255),
  image_url   VARCHAR(255),
  created_at  TIMESTAMPTZ NOT NULL DEFAULT now()
);

-- ---------- experience (work + education) ----------
CREATE TABLE IF NOT EXISTS experience (
  id           INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  type         VARCHAR(10)  NOT NULL DEFAULT 'work' CHECK (type IN ('work', 'education')),
  title        VARCHAR(150) NOT NULL,          -- position or degree
  organization VARCHAR(150) NOT NULL,          -- company or school
  location     VARCHAR(150),
  start_date   DATE NOT NULL,
  end_date     DATE NULL,                      -- NULL = present
  description  TEXT,
  created_at   TIMESTAMPTZ NOT NULL DEFAULT now(),
  CHECK (end_date IS NULL OR end_date >= start_date)
);

-- ---------- keep personal_info.updated_at current (MySQL's ON UPDATE) ----------
CREATE OR REPLACE FUNCTION portfolio_db.touch_updated_at() RETURNS trigger
LANGUAGE plpgsql AS $$
BEGIN
  NEW.updated_at := now();
  RETURN NEW;
END $$;

DROP TRIGGER IF EXISTS trg_personal_info_updated ON personal_info;
CREATE TRIGGER trg_personal_info_updated
  BEFORE UPDATE ON personal_info
  FOR EACH ROW EXECUTE FUNCTION portfolio_db.touch_updated_at();

-- ---------- Security: lock the tables away from Supabase's public API ----------
-- The PHP site connects as the database owner, so it is not affected.
-- RLS with no policies means the anon/authenticated API keys can read nothing.
ALTER TABLE users         ENABLE ROW LEVEL SECURITY;
ALTER TABLE personal_info ENABLE ROW LEVEL SECURITY;
ALTER TABLE skills        ENABLE ROW LEVEL SECURITY;
ALTER TABLE projects      ENABLE ROW LEVEL SECURITY;
ALTER TABLE experience    ENABLE ROW LEVEL SECURITY;

DO $$
BEGIN
  IF EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'anon') THEN
    REVOKE ALL ON SCHEMA portfolio_db FROM anon, authenticated;
    REVOKE ALL ON ALL TABLES IN SCHEMA portfolio_db FROM anon, authenticated;
  END IF;
END $$;

-- =========================================================
--  Sample data (edit everything later from the dashboard)
--  Items marked [EDIT] are placeholders: update them in the admin dashboard.
-- =========================================================
INSERT INTO personal_info (full_name, title, bio, email, phone, address, profile_image, github_url, linkedin_url, facebook_url)
VALUES ('James Belgica',
        'BSIT Student | Aspiring IT Professional',
        'My name is James Belgica, and I am a Bachelor of Science in Information Technology (BSIT) student. I am a simple, friendly, and hardworking person who always tries to do my best in everything I do. I enjoy learning new things, especially about technology and computers, because I want to improve my knowledge and skills.

My passions are playing basketball and traveling. I love playing basketball because it keeps me active, teaches me teamwork, and helps me develop discipline. I also enjoy traveling because I love exploring new places, experiencing different cultures, and creating unforgettable memories. During my free time, I also enjoy listening to music, watching movies, browsing social media, and spending time with my family and friends.

I know that I still have many things to learn and improve, but I am always willing to face challenges and work hard to achieve my goals. My dream is to become a successful IT professional, make my family proud, and build a better future for myself. I believe that with determination, patience, and confidence, I can achieve my dreams.',
        'james@example.com', '', '', 'assets/images/profile.jpg', '', '', '');

INSERT INTO skills (skill_name, category, proficiency) VALUES
('HTML & CSS',   'Web Development', 80),
('PHP',          'Web Development', 75),
('MySQL',        'Database',        75),
('JavaScript',   'Web Development', 65),
('Computer Troubleshooting', 'IT Support', 70),
('Teamwork',     'Soft Skills',     90),
('Discipline',   'Soft Skills',     85),
('Communication','Soft Skills',     80);

INSERT INTO projects (title, description, tech_stack, project_url, image_url) VALUES
('Dynamic Portfolio Website',
 'A personal portfolio with a secure admin dashboard. All content (personal info, skills, experience and projects) can be created, updated and deleted from the dashboard and appears on the site immediately.',
 'PHP, SQL, HTML, CSS, JavaScript', '', '');

INSERT INTO experience (type, title, organization, location, start_date, end_date, description) VALUES
('education', 'Bachelor of Science in Information Technology', '[EDIT] Your School Name', '', '2023-08-01', NULL,
 'Currently studying programming, web development, databases and networking.');

-- NOTE: No admin account is seeded. Open /admin/register.php once to
-- create the first admin (registration closes after the first account).
