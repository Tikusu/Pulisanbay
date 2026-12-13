# New Supabase project with a publishable key, minimal RLS and a private CV bucket

Inquiries, Applications, Jobs and CV files move to a Supabase project under a different account. The old project held only dummy data, so nothing is migrated and its schema is ignored: `supabase/schema.sql` is written fresh from the columns the code uses, and recreates the whole project (tables, RLS policies, bucket) from one file. One project serves both local dev and production for now.

The server uses the publishable (anon) key, not the service-role key, and RLS allows only what the site needs: insert into `inquiries` and `job_applications`, select available `jobs`, and upload to the CV bucket. A leaked key therefore cannot read applicant data.

The CV bucket is private, limited to `application/pdf` up to 3 MB to match the PHP validation. `cv_path` holds the object path rather than a public URL; staff open CVs from the Supabase dashboard or through a signed URL.

## Considered Options

- **Service-role key**: simpler, since RLS is bypassed, but a leak from the cPanel server would expose every Application and CV.
- **Public CV bucket** (the old setup): links work without signing, but anyone who has or guesses a URL can read a candidate's CV.

## Consequences

- `.cpanel.yml` copies files and never deletes them, so files removed from the repo (such as `config/db.php`) must be removed from the server by hand.
- The old project is deleted once the new one is verified in production, which also retires its still-valid keys.
