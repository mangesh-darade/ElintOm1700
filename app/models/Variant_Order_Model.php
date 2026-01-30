
<?php
class Variant_Order_Model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->created_by      = $this->session->userdata('user_id');
       
    }
    
    public function get_product_variants($product_id){
        $this->db->select('pv.*, u.name AS unit');
        $this->db->from('product_variants pv');
        $this->db->join('sma_products p', 'p.id = pv.product_id', 'left');
        $this->db->join('sma_units u', 'u.id = p.unit', 'left');
        $this->db->where('pv.group_id', '1');
        $this->db->where('pv.product_id', $product_id);
        
        $query = $this->db->get();
        return $query->result();
    }
    public function getRawMaterials($product_id, $location_id){
        if ($this->Owner || $this->Admin) {
            $location_id = $this->Settings->default_warehouse;
        }

        $sql = "
            SELECT DISTINCT
                bom.version_no,
                bom.notes,
                bom_items.bom_id,
                bom_items.material_id,
                bom_items.bom_ref,
                bom_items.quantity_required,
                bom_items.option_id,
                p.name AS raw_material,
                p.id AS raw_material_id,
                bom.product_id AS product_id,
                u.name AS unit_name,
                pb.is_batch_only,
                pb.min_batch_qty,
                bom_items.is_alternative,
                pb.sales_units,
                pi.expiry AS expiry_date,
                pi.batch_number AS batch_no,
                IFNULL(pi.batch_available_qty, 0) AS available_qty,
                w_all.name AS warehouse_name,              -- ✅ from all warehouses
                w_all.id AS warehouse_id,                  -- ✅ include warehouse ID
                IFNULL(wp_all.quantity, 0) AS warehouse_qty -- ✅ stock for each warehouse
            FROM sma_produnit_bill_of_material_items AS bom_items
            JOIN sma_produnit_bill_of_materials AS bom 
                ON bom_items.bom_id = bom.id
            LEFT JOIN sma_products p 
                ON bom_items.material_id = p.id
            LEFT JOIN sma_units u 
                ON bom_items.uom = u.id
            LEFT JOIN (
                SELECT pb1.*
                FROM sma_produnit_products_in_batches pb1
                INNER JOIN (
                    SELECT product_id, MAX(id) AS max_id
                    FROM sma_produnit_products_in_batches
                    GROUP BY product_id
                ) pb2 
                    ON pb1.product_id = pb2.product_id 
                    AND pb1.id = pb2.max_id
            ) AS pb 
                ON pb.product_id = bom.product_id
            LEFT JOIN (
                SELECT 
                    pi.product_id,
                    pi.warehouse_id,
                    pi.batch_number,
                    pi.expiry,
                    SUM(pi.quantity_balance) AS batch_available_qty
                FROM sma_purchase_items pi
                WHERE pi.warehouse_id = ?                 -- ✅ current location filter
                GROUP BY 
                    pi.product_id,
                    pi.warehouse_id,
                    pi.batch_number,
                    pi.expiry
            ) AS pi 
                ON pi.product_id = bom_items.material_id
            /* ✅ Join all warehouses (no filter) to show name and qty for all */
            LEFT JOIN sma_warehouses_products wp_all 
                ON wp_all.product_id = p.id
            LEFT JOIN sma_warehouses w_all 
                ON w_all.id = wp_all.warehouse_id
            LEFT JOIN sma_location_type lt 
                ON lt.id = w_all.location_type
            WHERE bom.product_id = ?
            AND (lt.type IS NULL OR lt.type != 'vendor') -- ✅ exclude vendor-type warehouses
            AND bom.version_no = (
                SELECT MAX(CAST(version_no AS UNSIGNED))
                FROM sma_produnit_bill_of_materials
                WHERE product_id = ? AND is_active = 1
            )
            AND bom.is_active = 1
            ORDER BY w_all.name, bom_items.material_id, pi.batch_number, pi.expiry;
        ";

        // ✅ Correct binding order
        $query = $this->db->query($sql, [
            (int)$location_id,  // For batch stock filter (pi)
            (int)$product_id,   // For BOM product
            (int)$product_id    // For version check
        ]);

        return $query->num_rows() > 0 ? $query->result() : false;
    }
    public function getAllCategories() {
        $this->db->where('flag_visible', 1)->group_start()->where('parent_id', NULL)->or_where('parent_id', 0)->group_end()->order_by('name');
        $q = $this->db->get("categories");
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function get_other_category($product_id)
{
    return $this->db->select('p.other_categories, c.name as primary_category')
        ->from('products p')
        ->join('categories c', 'c.id = p.category_id', 'left')
        ->where('p.id', $product_id)
        ->get()
        ->row();
}

    public function get_category_names_by_ids($ids) {
        if (empty($ids)) {
            return [];
        }
        // Make sure all values are integers
        $ids = array_map('intval', $ids);

        // Create placeholders: ?, ?, ?, ...
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        // Build the query
        $q = "SELECT name FROM sma_categories WHERE id IN ($placeholders)";
        $query = $this->db->query($q, $ids);
        return $query->result_array();
    }
    public function getAllBrands() {
        $q = $this->db->get("brands");
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
}
?>