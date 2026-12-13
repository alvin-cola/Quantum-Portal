# ---------------------------------------------------------------------------
# Public resources bucket with S3 static website hosting.
# Serves uploaded documents and a static status page (index.html).
# ---------------------------------------------------------------------------
resource "aws_s3_bucket" "resources" {
  bucket        = local.resources_bucket
  force_destroy = true

  tags = { Name = "${local.name}-resources", Purpose = "public-website" }
}

resource "aws_s3_bucket_ownership_controls" "resources" {
  bucket = aws_s3_bucket.resources.id

  rule {
    object_ownership = "BucketOwnerEnforced"
  }
}

# Website buckets must allow a public bucket policy; ACLs stay blocked.
resource "aws_s3_bucket_public_access_block" "resources" {
  bucket                  = aws_s3_bucket.resources.id
  block_public_acls       = true
  ignore_public_acls      = true
  block_public_policy     = false
  restrict_public_buckets = false
}

resource "aws_s3_bucket_website_configuration" "resources" {
  bucket = aws_s3_bucket.resources.id

  index_document {
    suffix = "index.html"
  }

  error_document {
    key = "error.html"
  }
}

resource "aws_s3_bucket_policy" "resources_public_read" {
  bucket = aws_s3_bucket.resources.id

  policy = jsonencode({
    Version = "2012-10-17"
    Statement = [{
      Sid       = "PublicReadForWebsite"
      Effect    = "Allow"
      Principal = "*"
      Action    = "s3:GetObject"
      Resource  = "${aws_s3_bucket.resources.arn}/*"
    }]
  })

  depends_on = [aws_s3_bucket_public_access_block.resources]
}

resource "aws_s3_bucket_server_side_encryption_configuration" "resources" {
  bucket = aws_s3_bucket.resources.id

  rule {
    apply_server_side_encryption_by_default {
      sse_algorithm = "AES256"
    }
  }
}

resource "aws_s3_bucket_cors_configuration" "resources" {
  bucket = aws_s3_bucket.resources.id

  cors_rule {
    allowed_methods = ["GET", "HEAD"]
    allowed_origins = ["*"]
    allowed_headers = ["*"]
    max_age_seconds = 3600
  }
}

# Starter pages so the website endpoint works before the first deployment.
resource "aws_s3_object" "index" {
  bucket       = aws_s3_bucket.resources.id
  key          = "index.html"
  content_type = "text/html"
  content      = templatefile("${path.module}/templates/status.html.tftpl", { build_sha = "infrastructure-only", version = "-", app_url = "http://${aws_eip.web.public_ip}" })

  # The deploy job overwrites this page with the live build details.
  lifecycle {
    ignore_changes = [content, etag]
  }
}

resource "aws_s3_object" "error" {
  bucket       = aws_s3_bucket.resources.id
  key          = "error.html"
  content_type = "text/html"
  content      = "<!doctype html><title>Quantum Minds | Not found</title><body style=\"background:#0b0712;color:#d48cff;font-family:sans-serif;padding:3rem\"><h1>This document is no longer available</h1><p>Please visit the Quantum Minds portal for current resources.</p></body>"
}

# ---------------------------------------------------------------------------
# Private artifacts bucket: release bundles built by GitHub Actions.
# ---------------------------------------------------------------------------
resource "aws_s3_bucket" "artifacts" {
  bucket        = local.artifacts_bucket
  force_destroy = true

  tags = { Name = "${local.name}-artifacts", Purpose = "release-artifacts" }
}

resource "aws_s3_bucket_public_access_block" "artifacts" {
  bucket                  = aws_s3_bucket.artifacts.id
  block_public_acls       = true
  block_public_policy     = true
  ignore_public_acls      = true
  restrict_public_buckets = true
}

resource "aws_s3_bucket_server_side_encryption_configuration" "artifacts" {
  bucket = aws_s3_bucket.artifacts.id

  rule {
    apply_server_side_encryption_by_default {
      sse_algorithm = "AES256"
    }
  }
}

# Keep storage costs near zero: old releases expire after 14 days.
resource "aws_s3_bucket_lifecycle_configuration" "artifacts" {
  bucket = aws_s3_bucket.artifacts.id

  rule {
    id     = "expire-old-releases"
    status = "Enabled"

    filter {
      prefix = "releases/"
    }

    expiration {
      days = 14
    }
  }
}
