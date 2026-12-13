-- Pulisanbay — Supabase schema
--
-- Recreates everything the site needs in an empty Supabase project:
-- tables, RLS policies and the private CV bucket. Run it once in the
-- project's SQL Editor. See docs/adr/0001-supabase-project-anon-key-private-cv-bucket.md.
--
-- The site talks to Supabase with the publishable key, i.e. as the `anon`
-- role. anon may only:
--   - insert Inquiries and Applications (never read them back),
--   - read Jobs that are available,
--   - upload a CV into the `cvs` bucket (never read or overwrite one).
-- Staff read everything from the dashboard, which bypasses RLS.
--
-- The bucket id below must match SUPABASE_STORAGE_BUCKET in .env.

-- ---------------------------------------------------------------------------
-- Inquiries: messages prospective guests send through the contact form
-- ---------------------------------------------------------------------------
create table public.inquiries (
    id          bigint generated always as identity primary key,
    created_at  timestamptz not null default now(),
    name        text not null,
    email       text not null,
    whatsapp    text not null,
    message     text not null
);

alter table public.inquiries enable row level security;

revoke all on public.inquiries from anon, authenticated;
grant insert (name, email, whatsapp, message) on public.inquiries to anon;

create policy "anon can submit inquiries"
    on public.inquiries for insert to anon
    with check (true);

-- ---------------------------------------------------------------------------
-- Jobs: open positions shown on the Careers page, entered by staff
-- ---------------------------------------------------------------------------
create table public.jobs (
    id           bigint generated always as identity primary key,
    created_at   timestamptz not null default now(),
    title        text not null,
    department   text not null,
    description  text not null,
    available    boolean not null default true
);

alter table public.jobs enable row level security;

revoke all on public.jobs from anon, authenticated;
grant select (id, created_at, title, department, description, available) on public.jobs to anon;

create policy "anon can read available jobs"
    on public.jobs for select to anon
    using (available);

-- ---------------------------------------------------------------------------
-- Applications: candidates' submissions, with a CV in the private bucket
-- ---------------------------------------------------------------------------
create table public.job_applications (
    id                 bigint generated always as identity primary key,
    created_at         timestamptz not null default now(),
    name               text not null,
    email              text not null,
    phone              text not null,
    previous_position  text not null,
    division           text not null,
    expected_salary    numeric not null check (expected_salary > 0),
    cv_path            text not null  -- '<bucket>/<file>.pdf' in Storage
);

alter table public.job_applications enable row level security;

revoke all on public.job_applications from anon, authenticated;
grant insert (name, email, phone, previous_position, division, expected_salary, cv_path)
    on public.job_applications to anon;

create policy "anon can submit applications"
    on public.job_applications for insert to anon
    with check (true);

-- ---------------------------------------------------------------------------
-- CV bucket: private, PDF only, 3 MB (matches api/submit-application.php)
-- ---------------------------------------------------------------------------
insert into storage.buckets (id, name, public, file_size_limit, allowed_mime_types)
values ('cvs', 'cvs', false, 3145728, array['application/pdf']);

create policy "anon can upload CVs"
    on storage.objects for insert to anon
    with check (bucket_id = 'cvs');
