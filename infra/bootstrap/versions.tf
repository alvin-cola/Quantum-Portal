# One-time bootstrap stack, run from a laptop with admin credentials.
# It creates what the pipeline needs before the pipeline can run:
#   1. the private, encrypted S3 bucket that stores Terraform state
#   2. the GitHub OIDC identity provider
#   3. the IAM role GitHub Actions assumes (no access keys anywhere)
# Its own small state file stays local (terraform.tfstate is git-ignored).

terraform {
  required_version = ">= 1.10.0"

  required_providers {
    aws = {
      source  = "hashicorp/aws"
      version = "~> 6.0"
    }
  }
}

provider "aws" {
  region = var.aws_region

  default_tags {
    tags = {
      Project     = var.project
      Environment = "shared"
      ManagedBy   = "terraform"
      Stack       = "bootstrap"
      Course      = "CNW2203"
    }
  }
}
