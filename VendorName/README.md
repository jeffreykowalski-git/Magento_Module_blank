# Magento Module Blank Template

A starter template for creating custom Magento 2 modules.

## Usage

1. Clone or download this repository into your Magento project's `app/code` directory.

2. Rename the placeholder directories:
   - `[VendorName]` → Your vendor namespace.
   - `[ModuleName]` → Your module name.

   Your resulting directory structure should be:

   `app/code/VendorName/ModuleName`

3. Update the corresponding file and class references:
   - `VendorName_ModuleName` → Your module's registration name.
   - Update any placeholder module references and namespaces throughout the files, maintaining the appropriate capitalization.

4. Enable your module from the Magento project root:

   ```bash
   bin/magento module:enable VendorName_ModuleName
   ```

5. Register the module and apply any pending setup changes:

   ```bash
   bin/magento setup:upgrade
   ```

6. Verify that Magento recognizes your module:

   ```bash
   bin/magento module:status
   ```

   Look for your module in the enabled modules list.

7. Flush the cache if necessary:

   ```bash
   bin/magento cache:flush
   ```

## Credit

Based on Mark Shust's excellent quick crash course on Magento modules:

[Magento Module Development – Mark Shust](https://www.youtube.com/watch?v=C1DlspXjPRE&list=PLhDim2oFOKS_i4wXaDfAXHYMglbOiF2ZU&index=7)

Explore more of Mark's courses at [M.academy](https://m.academy/about/mark-shust/).