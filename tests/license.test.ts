import { describe, expect, it } from "vitest"

import { isLicenseKeyFormatValid } from "../src/index"

describe("polar-license-sdk", () => {
  it("validates clean license key formats", () => {
    expect(isLicenseKeyFormatValid("MRKL-LIVE-94A2-88F1")).toBe(true)
    expect(isLicenseKeyFormatValid("short")).toBe(false)
    expect(isLicenseKeyFormatValid("bad key with spaces")).toBe(false)
  })
})
