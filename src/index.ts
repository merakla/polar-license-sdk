export interface VerifyLicenseOptions {
  key: string
  productSlug: string
  domain?: string
  endpoint?: string
}

export interface VerifyLicenseResult {
  valid: boolean
  status: string
  productSlug?: string | null
  activationLimit?: number | null
  expiresAt?: string | null
  graceTtlSeconds?: number
  error?: string
}

export async function verifyMeraklaLicense(
  options: VerifyLicenseOptions
): Promise<VerifyLicenseResult> {
  const endpoint = options.endpoint ?? "https://merakla.com/api/licenses/verify"
  const res = await fetch(endpoint, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      key: options.key.trim(),
      productSlug: options.productSlug,
      domain: options.domain,
    }),
  })

  const data = (await res.json()) as VerifyLicenseResult
  return data
}

export function isLicenseKeyFormatValid(key: string): boolean {
  const trimmed = key.trim()
  return trimmed.length >= 6 && trimmed.length <= 128 && !/\s/.test(trimmed)
}
