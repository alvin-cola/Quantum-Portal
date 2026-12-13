variable "aws_region" {
  description = "AWS region for all resources."
  type        = string
  default     = "eu-west-1"
}

variable "project" {
  description = "Short project name used as a prefix for every resource."
  type        = string
  default     = "quantum-portal"

  validation {
    condition     = can(regex("^[a-z0-9-]{3,20}$", var.project))
    error_message = "Use 3-20 lowercase letters, digits or hyphens."
  }
}

variable "github_owner" {
  description = "GitHub user or organisation that owns the repository."
  type        = string
}

variable "github_repo" {
  description = "Repository name (without the owner)."
  type        = string
}

variable "deploy_branch" {
  description = "Branch whose pushes may deploy to AWS."
  type        = string
  default     = "main"
}

variable "github_owner_id" {
  description = "Numeric GitHub user/org ID (immutable), as it appears in the OIDC sub claim."
  type        = string
}

variable "github_repo_id" {
  description = "Numeric GitHub repository ID (immutable), as it appears in the OIDC sub claim."
  type        = string
}
