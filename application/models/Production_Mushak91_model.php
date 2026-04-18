<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Mushak91_model extends CI_Model {

	public function getCompanyDetails()
    { 
      $this->db->select('*');
      $this->db->from('company_settings cs');
      $query = $this->db->get();
      return $query->row();
    } 
    public function get_opening_balance_91_vat($date){
      $sql   = "SELECT * FROM opening_balance_91 WHERE `closing_date` = '$date'";
      $query = $this->db->query($sql);
      return $query->result();
  }
  public function get_opening_balance_91_sd($date){
      $sql   = "SELECT * FROM opening_balance_91 WHERE `closing_date` = '$date'";
      $query = $this->db->query($sql);
      return $query->result();
  }




//part 3 note 1
public function salesZeroVatDerectall($date){
   
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        //$sql = "SELECT * FROM sales  join sales_item on sales.id=sales_item.sales_id join item on sales_item.item_id=item.id join hs_code on hs_code.id=item.hs_code  WHERE  sales_type = '1' AND  foreign_sales_type='Direct' and sales.date between '$start_date' and '$end_date' and  sales_item.vat='0'";
       $sql = "SELECT * FROM sales 
       join sales_item on sales.id=sales_item.sales_id 
       join items on sales_item.item_id=items.id 
    
       join cpc_code on sales.cpc_code_id=cpc_code.id 
       join custom_house on sales.custom_house=custom_house.id 
    
       join hs_code on hs_code.id=sales_item.hscode_id 
       WHERE  sales_type = '1' 
       AND  sales_category = '2' 
       AND  foreign_sales_type = 'Direct' 
 
       AND  `date` between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
    }
    //part 3 note 2
    public function salesZeroVatDerectallF($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        //$sql = "SELECT * FROM sales  join sales_item on sales.id=sales_item.sales_id join item on sales_item.item_id=item.id join hs_code on hs_code.id=item.hs_code  WHERE  sales_type = '1' AND  foreign_sales_type='Direct' and sales.date between '$start_date' and '$end_date' and  sales_item.vat='0'";
       $sql = "SELECT * FROM sales 
       join sales_item on sales.id=sales_item.sales_id 
       join items on sales_item.item_id=items.id 
       join cpc_code on sales.cpc_code_id=cpc_code.id 
       join custom_house on sales.custom_house=custom_house.id 
       join hs_code on hs_code.id=sales_item.hscode_id 
       WHERE  sales_type = '1' 
       AND  sales_category = '2' 
       AND  foreign_sales_type = 'Indirect' 
 
       AND  `date` between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
    }
    //part 3 note 3
    public function get_detactAll($date){
       
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
     //$sql = "SELECT * FROM sales  join sales_item on sales.id=sales_item.sales_id join item on sales_item.item_id=item.id join hs_code on hs_code.id=item.hs_code  WHERE  sales_type = '0' AND  foreign_sales_type='Direct' and sales.date between '$start_date' and '$end_date'";
        $sql = "SELECT * FROM sales_item join sales on sales.id=sales_item.sales_id 
        join items on items.id=sales_item.item_id 
        join hs_code on hs_code.id=sales_item.hscode_id 
        WHERE sales_item.vat_type=3 and sales.sales_type = 1 
        and sales.date between '$start_date' and '$end_date'";
     $query = $this->db->query($sql);
     return $query->result();
    }
    //part 3 note 4
    public function get_detactAll15($date){
       
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT * FROM sales_item 
        join sales on sales.id=sales_item.sales_id 
        join items on items.id=sales_item.item_id 
        join hs_code on hs_code.id=sales_item.hscode_id 
        WHERE sales_item.vat_type=1 
        and sales.sales_type = 1 
        and sales.date 
        between '$start_date' and '$end_date'";
      
     $query = $this->db->query($sql);
     return $query->result();
    }
    //part 3 note 5
    
    public function get_detactAllmrp1($date){
       
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT * FROM sales_item join sales on sales.id=sales_item.sales_id 
        join items on items.id=sales_item.item_id 
        join hs_code on hs_code.id=sales_item.hscode_id 
        WHERE sales_item.vat_type=6 and sales.sales_type = 1 and sales.date 
        between '$start_date' and '$end_date'";
        $query = $this->db->query($sql);
     return $query->result();
    }
    
    //part 3 note 6
    public function get_detactAllFixed($date){
       
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT *, unit.abbr FROM sales_item 
                join sales on sales.id=sales_item.sales_id 
                join items on items.id=sales_item.item_id 
                join hs_code on hs_code.id=sales_item.hscode_id 
                join unit on unit.id=items.unit_id 
                WHERE sales_item.vat_type='4' and sales.sales_type = 1 and sales.date between '$start_date' and '$end_date'";
    
     $query = $this->db->query($sql);
     return $query->result();
    }
    //part 3 note 7
    public function get_detactAllWithoutFixed($date){
       
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT * FROM sales_item 
        join sales on sales.id=sales_item.sales_id 
        join items on items.id=sales_item.item_id 
        join hs_code on hs_code.id=sales_item.hscode_id 
        WHERE sales_item.vat_type=5 and sales.sales_type = 1 and sales.date between '$start_date' and '$end_date'";
    
     $query = $this->db->query($sql);
     return $query->result();
    }
    //part 3 note 8
    public function retail_wholesale_trade($date){
       
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT * FROM sales_item 
        join sales on sales.id=sales_item.sales_id 
        join items on items.id=sales_item.item_id 
        join hs_code on hs_code.id=sales_item.hscode_id 
        WHERE sales_item.vat_type=7 and sales.sales_type = 1 
        and sales.date between '$start_date' 
        and '$end_date'";
    
     $query = $this->db->query($sql);
     return $query->result();
    }





//part 4 note 10
public function purchaseZeroVatDerectallF($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT * FROM purchase_item
                JOIN purchase ON purchase.id=purchase_item.purchase_id
                JOIN items ON items.id=purchase_item.item_id
                JOIN hs_code ON hs_code.id=purchase_item.hs_code_id
                WHERE purchase_item.vat_type='2'
                AND purchase.purchase_category='1'
                AND purchase_item.rebate='2'
                AND purchase.entry_date
                between '$start_date' and '$end_date' ";
        $query = $this->db->query($sql);
        return $query->result();
    }
    //part 4 note 11
    public function purchaseZeroVatDerectall($date){
      $start_date=$date['start_date'];
      $end_date=$date['end_date'];
      $sql = "SELECT * FROM purchase_item
              JOIN purchase ON purchase.id=purchase_item.purchase_id
              JOIN custom_house ON purchase.custom_house=custom_house.id
              JOIN cpc_code ON purchase.cpc_code_id=cpc_code.id
              JOIN items ON items.id=purchase_item.item_id
              JOIN hs_code ON hs_code.id=purchase_item.hs_code_id
              WHERE purchase_item.vat_type='2'
              AND purchase.purchase_category='2'
              AND purchase_item.rebate='2'
              AND purchase.entry_date between '$start_date' AND '$end_date' ";
      $query = $this->db->query($sql);
    return $query->result();
    }
    //part 4 note 12
    public function purchaseZeroVatDerectallDed($date){
      $start_date=$date['start_date'];
      $end_date=$date['end_date'];
      $sql = "SELECT * FROM purchase_item
              JOIN purchase ON purchase.id=purchase_item.purchase_id
              JOIN items ON items.id=purchase_item.item_id
              JOIN hs_code ON hs_code.id=purchase_item.hs_code_id
              WHERE purchase_item.vat_type='3'
              AND purchase_category='1'
              AND purchase_item.rebate='2'
              AND purchase.entry_date
              between '$start_date' AND '$end_date' ";
      $query = $this->db->query($sql);
      return $query->result();
    }
    //part 4 note 13
    public function purchaseZeroVatDerectallDedF($date){
      $start_date=$date['start_date'];
      $end_date=$date['end_date'];
    $sql = "SELECT * FROM purchase_item
            JOIN purchase ON purchase.id=purchase_item.purchase_id
            JOIN cpc_code ON purchase.cpc_code_id=cpc_code.id
            JOIN custom_house ON purchase.custom_house=custom_house.id
            JOIN items ON items.id=purchase_item.item_id
            JOIN hs_code ON hs_code.id=purchase_item.hs_code_id
            WHERE purchase_item.vat_type='3'
            AND purchase_category='2'
            AND purchase_item.rebate='2'
            AND purchase.entry_date between '$start_date' AND '$end_date' ";
    $query = $this->db->query($sql);
    //print_r($this->db->last_query());
    return $query->result();
    }

    //part 4 note 14
     public function purchaseRularL($date){
     $start_date=$date['start_date'];
     $end_date=$date['end_date'];
      $sql = "SELECT * FROM purchase_item
              JOIN purchase ON purchase.id=purchase_item.purchase_id
              JOIN items ON items.id=purchase_item.item_id
              JOIN hs_code ON hs_code.id=purchase_item.hs_code_id
              WHERE purchase_item.vat_type=1
              AND purchase_item.rebate=1
              AND purchase_category='1'
              AND purchase.entry_date
              between '$start_date' AND '$end_date' ";
      $query = $this->db->query($sql);
      return $query->result();
     }
     //part 4 note 15
     public function purchaseRularF($date){
         $start_date=$date['start_date'];
         $end_date=$date['end_date'];
         $sql = "SELECT * FROM purchase_item
                JOIN purchase ON purchase.id=purchase_item.purchase_id
                JOIN cpc_code ON purchase.cpc_code_id=cpc_code.id
                JOIN custom_house ON purchase.custom_house=custom_house.id
                JOIN items ON items.id=purchase_item.item_id
                JOIN hs_code ON hs_code.id=purchase_item.hs_code_id
                WHERE purchase_item.vat_type='1'
                AND purchase_category='2'
                AND purchase_item.rebate='1'
                AND purchase.entry_date
                between '$start_date' AND '$end_date' ";
      $query = $this->db->query($sql);
      return $query->result();
     }
     //part 4 note 16
     public function purchaseRularExIdalL($date){
         $start_date=$date['start_date'];
         $end_date=$date['end_date'];
        $sql = "SELECT * FROM purchase_item
                JOIN purchase ON purchase.id=purchase_item.purchase_id
                JOIN items ON items.id=purchase_item.item_id
                JOIN hs_code ON hs_code.id=purchase_item.hs_code_id
                WHERE purchase_item.vat_type='5'
                AND purchase_category='1'
                AND purchase_item.rebate='1'
                AND purchase.entry_date
                between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
     }
     //part 4 note 17
     public function purchaseRularExIdalF($date){
         $start_date=$date['start_date'];
         $end_date=$date['end_date'];
        $sql = "SELECT * FROM purchase_item
                JOIN purchase ON purchase.id=purchase_item.purchase_id
                JOIN cpc_code ON purchase.cpc_code_id=cpc_code.id
                JOIN custom_house ON purchase.custom_house=custom_house.id
                JOIN items ON items.id=purchase_item.item_id
                JOIN hs_code ON hs_code.id=purchase_item.hs_code_id
                WHERE purchase_item.vat_type='5'
                AND purchase_category='2'
                AND purchase_item.rebate='1'
                AND purchase.entry_date
                between '$start_date' AND '$end_date' ";
        $query = $this->db->query($sql);
        return $query->result();
     }
    //part 4 note 18
     public function purchaseRularfiexed($date){

        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT *,unit.abbr FROM purchase_item 
        JOIN purchase ON purchase.id=purchase_item.purchase_id
        JOIN items ON items.id=purchase_item.item_id
        JOIN hs_code ON hs_code.id=purchase_item.hs_code_id
        JOIN unit ON unit.id=items.unit_id
        WHERE purchase_item.vat_type='4'
        AND purchase_category='1'
        AND purchase_item.rebate='1'
        AND purchase.entry_date
        between '$start_date' AND '$end_date'";
         $query = $this->db->query($sql);
      return $query->result();
     }
     //part 4 note 19 AND purchase_category='1'
     public function trunoverAll($date){
      $start_date=$date['start_date'];
      $end_date=$date['end_date'];
      $sql = "SELECT * FROM purchase_item
              JOIN purchase ON purchase.id=purchase_item.purchase_id
              JOIN items ON items.id=purchase_item.item_id
              JOIN hs_code ON hs_code.id=purchase_item.hs_code_id
              WHERE purchase_item.vat_type='6'
              AND purchase_item.rebate='2'
              AND purchase_category='1'
              AND purchase.entry_date
              between '$start_date' AND '$end_date' ";
      $query = $this->db->query($sql);
      return $query->result();
     }
     //part 4 note 20 AND purchase_category='1'
     public function unigisterAll($date){
      $start_date=$date['start_date'];
      $end_date=$date['end_date'];
      $sql = "SELECT * FROM purchase_item
              JOIN purchase ON purchase.id=purchase_item.purchase_id
              JOIN items ON items.id=purchase_item.item_id
              JOIN hs_code ON hs_code.id=purchase_item.hs_code_id
              WHERE purchase_item.vat_type='7'
              AND purchase_item.rebate='2'
              AND purchase_category='1'
              AND purchase.entry_date between '$start_date' AND '$end_date' ";
      $query = $this->db->query($sql);
      return $query->result();
     }
    //part 4 note 21
    public function nonrebatableL($date){
      $start_date=$date['start_date'];
      $end_date=$date['end_date'];
    $sql = "SELECT * FROM purchase_item
            JOIN purchase ON purchase.id=purchase_item.purchase_id
            JOIN items ON items.id=purchase_item.item_id
            JOIN hs_code ON hs_code.id=purchase_item.hs_code_id
            WHERE purchase_item.rebate = '0'
            AND purchase_item.vat_type NOT IN(6,7)
            AND purchase_category='1'
            AND purchase.entry_date
            between '$start_date' AND '$end_date' ";
    $query = $this->db->query($sql);
    return $query->result();
     }
    //part 4 note 22
    public function nonrebatableF($date){
      $start_date=$date['start_date'];
      $end_date=$date['end_date'];
      $sql = "SELECT * FROM purchase_item
              JOIN purchase ON purchase.id=purchase_item.purchase_id
              JOIN custom_house ON purchase.custom_house=custom_house.id
              JOIN items ON items.id=purchase_item.item_id
              JOIN hs_code ON hs_code.id=purchase_item.hs_code_id
              JOIN cpc_code ON purchase.cpc_code_id=cpc_code.id
              WHERE purchase_item.rebate='0'
              AND purchase_category='2'
              AND purchase.entry_date
              between '$start_date' AND '$end_date'";
      $query = $this->db->query($sql);
      return $query->result();
     }


//////////////////////////<< PART -5 >>/////////////////////////////////////

        //part 5 Note 24
      public function totalDeductedVatSupply($date){
         $start_date=$date['start_date'];
         $end_date=$date['end_date'];
         $sql = "SELECT svi.*,sv.vds_no,s.supplier_name,s.s_bin_nid,s.s_address   
         FROM supply_vds_item AS svi,supply_vds AS sv,supplier AS s
         where svi.vds_id=sv.id AND svi.supplier_id=s.id AND svi.entry_date  between '$start_date' and '$end_date' ";
         $query = $this->db->query($sql);
         return $query->result();
      }

        //part 5 Note 24
     public function totalDeductedVatSupplyAll($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
     
        $sql = "SELECT svi.*,sv.vds_no,s.supplier_name,s.s_bin_nid,s.s_address   
        FROM supply_vds_item AS svi,supply_vds AS sv,supplier AS s
        where svi.vds_id=sv.id AND svi.supplier_id=s.id AND svi.entry_date  between '$start_date' and '$end_date' ";
        $query = $this->db->query($sql);
        return $query->result();
       }




        //part 5 Note 25
     public function notpaybank($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
    
        $sql = "SELECT p.* FROM payble_mushak AS p
         WHERE p.pay_type=25 AND p.pay_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
    
        return $query->result();
        }

        //part 5 note 26
    public function totalDebitVat($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
     
        $sql = "SELECT svi.*,sv.debit_note_no,sv.total_d_vat,sv.total_d_sd,s.supplier_name,s.s_bin_nid,s.s_address   
        FROM debit_note_item AS svi,debit_note AS sv,supplier AS s
        where svi.debit_note_id=sv.id AND sv.supplier_id=s.id AND sv.dn_issue_date  between '$start_date' AND '$end_date' ";
        $query = $this->db->query($sql);
        return $query->result();
        }

        //part 5 Note 27
   public function totalVatSalsenot15Table($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT * FROM payble_voucher WHERE execute_date BETWEEN '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
        }



//////////////////////////<< PART -6 >>/////////////////////////////////////
        //part 6 note 29



       public function totalDeductedVatReceiveAll($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
     
        $sql = "SELECT rvi.*,rv.vds_no,c.customer_name,c.c_bin_nid,c.c_address 
        FROM receive_vds_item AS rvi,receive_vds AS rv,customers AS c
        where rvi.vds_id=rv.id AND rvi.customer_id=c.id AND rvi.entry_date  between '$start_date' AND '$end_date' ";
        $query = $this->db->query($sql);
        return $query->result();
       }

        //part 6 note 30
       public function totalAtPurchase($date){
         $start_date=$date['start_date'];
         $end_date=$date['end_date'];
        
         $sql = "SELECT sum(at_amount) as at_amount 
         FROM purchase_item join purchase ON purchase.id = purchase_item.purchase_id
         WHERE purchase.entry_date between '$start_date' and '$end_date'";
        
         $query = $this->db->query($sql);
         
         return $query->row();
         }

         //part 6 note 30
         public function totalAtPurchaseNote($date){
            $start_date=$date['start_date'];
            $end_date=$date['end_date'];
            $sql = "SELECT purchase_item.at_amount, purchase.vendor_invoice, 
            purchase.chalan_date,purchase.custom_house,custom_house.house_name 
            FROM purchase, purchase_item,custom_house  WHERE  purchase_type='1' 
            AND purchase.custom_house = custom_house.id AND purchase.id = purchase_item.purchase_id 
            AND purchase.entry_date between '$start_date' and '$end_date'";
            $query = $this->db->query($sql);
            return $query->result();
            }


        //part 6 note 31
        public function totalCreditVat($date){
          $start_date=$date['start_date'];
          $end_date=$date['end_date'];
        
          $sql = "SELECT cdi.*,cd.credit_note_no,cd.total_c_vat,cd.total_c_sd,c.customer_name,c.c_bin_nid,c.c_address   
          FROM credit_note_item AS cdi,credit_note AS cd,customers AS c
          where cdi.credit_note_id=cd.id AND cd.customer_id=c.id AND cd.cn_issue_date  between '$start_date' AND '$end_date' ";
          $query = $this->db->query($sql);
          return $query->result();
        }

            //part 6 note 32
       public function totalVatNonRebatePurchase($date){
         $start_date=$date['start_date'];
         $end_date=$date['end_date'];
         $sql = "SELECT * FROM receivable_voucher WHERE execute_date BETWEEN '$start_date' AND '$end_date'";
         $query = $this->db->query($sql);
         return $query->result();
        }
        



    

       //////////////////////////<< PART -7 >>/////////////////////////////////////



        //part 7 note 38
      public function totalDebitSd($date){
                $start_date=$date['start_date'];
                $end_date=$date['end_date'];
        
        $sql = "SELECT svi.*,sv.debit_note_no,sv.total_d_vat,sv.total_d_sd,s.supplier_name,s.s_bin_nid,s.s_address   
        FROM debit_note_item AS svi,debit_note AS sv,supplier AS s
        where svi.debit_note_id=sv.id AND sv.supplier_id=s.id AND sv.dn_issue_date  between '$start_date' AND '$end_date' ";
        $query = $this->db->query($sql);
        return $query->result();
        }

        //part 7 note 39
      public function totalCreditSd($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
     
        $sql = "SELECT cdi.*,cd.credit_note_no,cd.total_c_vat,cd.total_c_sd,c.customer_name,c.c_bin_nid,c.c_address   
        FROM credit_note_item AS cdi,credit_note AS cd,customers AS c
        where cdi.credit_note_id=cd.id AND cd.customer_id=c.id AND cd.cn_issue_date  between '$start_date' AND '$end_date' ";
        $query = $this->db->query($sql);
        return $query->result();
       }




    //For Note 40
    public function getNote32Sales($date){
      $start_date=$date['start_date'];
      $end_date=$date['end_date'];

      $sql = "SELECT t2.item_id, SUM(t2.qty) AS s_qty FROM sales_item AS t2 
      INNER JOIN sales as t1 ON t1.id = t2.sales_id WHERE t1.sales_type =2 AND t1.cdate  BETWEEN '$start_date' AND '$end_date' GROUP BY t2.item_id";
      $query = $this->db->query($sql);
      return $query->result();
  }

  public function getItemInfo($item_id){
      $sql = "SELECT * FROM `items` WHERE id = '$item_id'";
      $query = $this->db->query($sql);
      return $query->row();
  }

  public function getItemFromBOM($item_id){
      $sql = "SELECT id FROM `item_bom_table` WHERE status = 1 AND item_id = '$item_id'";
      $query = $this->db->query($sql);
      return $query->row();
  }

  public function getMaterialByBOM($bom_id){
      $sql = "SELECT material_id FROM `item_raw_materials` WHERE bom_id = '$bom_id'";
      $query = $this->db->query($sql);
      return $query->result();
  }

  public function getNote32Elements($date, $mid){
      $start_date=$date['start_date'];
      $end_date=$date['end_date'];
      $sql = "SELECT *, pr.qty p_qty,(sum(pr.tax_amount)/sum(pr.qty)) AS vat_r,
      (sum(pr.sd_amount)/sum(pr.qty)) AS sd_r FROM purchase_item AS pr, 
      item_raw_materials AS ir, items AS it 
      WHERE ir.material_id = pr.item_id 
      AND it.id = pr.item_id 
      AND pr.rebate = 0 
      AND pr.item_id = $mid 
      AND pr.entry_date  BETWEEN '$start_date' AND '$end_date'  GROUP BY  pr.item_id";
      $query = $this->db->query($sql);
      return $query->row();
  }












       //part 7 note 40
     public function totalPurchaseSalesSd($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
    
        $sql = "SELECT 
        sum(calculated_sd.sd_value) AS sd
        FROM
        (
        SELECT 
        ((((t2.qty * (t4.material_qty + t4.wastage_qty))*t4.material_rate)*t5.item_sd)/100) AS sd_value
        FROM sales AS t1
        INNER JOIN
        sales_item as t2
        on
        t1.id = t2.sales_id
        INNER JOIN
        item_bom_table AS t3
        ON
        t2.item_id = t3.item_id
        INNER JOIN
        item_raw_materials AS t4
        ON
        t3.id = t4.bom_id
        INNER JOIN
        purchase_item AS t5
        ON
        t4.material_id = t5.item_id
        WHERE t1.sales_type =1 and t5.rebate = 0 and t1.cdate BETWEEN '$start_date' AND '$end_date'
        ) as
         calculated_sd";
    
     $query = $this->db->query($sql);
     return $query->row();
    }

    //part 7 note 41
    public function vatinterest($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT p.* FROM payble_mushak AS p WHERE p.pay_type=41 AND p.pay_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
       }
 
    //part 7 note 42
       public function sdinterest($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT p.* FROM payble_mushak AS p WHERE p.pay_type=42 AND p.pay_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
       }

    //part 7 note 43
       public function nonsubmissionPenalty($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT p.* FROM payble_mushak AS p WHERE p.pay_type=43 AND p.pay_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
       }
    //part 7 note 44
       public function otherPenalty($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT p.* FROM payble_mushak AS p WHERE p.pay_type=44 AND p.pay_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
       }

    //part 7 note 45
       public function paybleExise($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT p.* FROM payble_mushak AS p WHERE p.pay_type=45 AND p.pay_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
       }
    
    //part 7 note 46
       public function paybleDevelopment($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT p.* FROM payble_mushak AS p WHERE p.pay_type=46 AND p.pay_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
       }

    //part 7 note 47
       public function paybleIct($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT p.* FROM payble_mushak AS p WHERE p.pay_type=47 AND p.pay_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
       }
   //part 7 note 48
       public function paybleHealth($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT p.* FROM payble_mushak AS p WHERE p.pay_type=48 AND p.pay_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
       }
       //part 7 note 49
       public function paybleEnvironment($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT p.* FROM payble_mushak AS p WHERE p.pay_type=49 AND p.pay_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
       }
    
    
       	 ////////////////////////////////////////not recognize/////////////////////////////////

    //////not recognize
       public function Lclosingvat($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT p.* FROM payble_mushak AS p WHERE p.pay_type=52 AND p.pay_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
       }
          //Not Recognize
    public function Lclosingsd($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
     
        $sql = "SELECT p.* FROM payble_mushak AS p WHERE p.pay_type=53 AND p.pay_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
     
        return $query->result();
       }
           
       //Not Recognize
       public function totalVatNonRebateTable($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
       
        $sql = "SELECT 
        t2.qty as s_qty ,t4.material_qty,t4.wastage_qty,t4.material_rate,t5.item_tax,t5.qty as p_qty,t5.item_sd,t5.sd_amount,t6.item_name
        FROM sales AS t1
        INNER JOIN
        sales_item as t2
        on
        t1.id = t2.sales_id
        INNER JOIN
        item_bom_table AS t3
        ON
        t2.item_id = t3.item_id
        INNER JOIN
        item_raw_materials AS t4
        ON
        t3.id = t4.bom_id
        INNER JOIN
        items AS t6
        ON
        t6.id = t4.material_id
        INNER JOIN
        purchase_item AS t5
        ON
        t4.material_id = t5.item_id
        WHERE t1.sales_type =1 and t5.rebate =0   and t1.cdate BETWEEN '$start_date' AND '$end_date'
        
        ";
       
       $query = $this->db->query($sql);
       
       return $query->result();
       }
    
    






	 ////////////////////////////////////////part 8 start/////////////////////////////////
	//part 8 //Note 54

       public function remainingVat($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT p.* FROM payble_mushak AS p WHERE p.pay_type=54 AND p.pay_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
       }
    
    	//part 8 //Note 55
       public function remainingSd($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT p.* FROM payble_mushak AS p WHERE p.pay_type=55 AND p.pay_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
       }
    









	////////////////////////////////////////part 9 start/////////////////////////////////
    //Part 9 //Note-58
    public function vatdeposite($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT tc.* FROM treasurry_challan AS tc WHERE tc.t_type=58 AND tc.execute_date  between '$start_date' AND '$end_date'";
         $query = $this->db->query($sql);
         return $query->result();
       }

     //Part 9 //Note-59
     public function sddeposite($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT tc.* FROM treasurry_challan AS tc WHERE tc.t_type=59 AND tc.execute_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
        }

     //Part 9 //Note-60
    public function exisedeposite($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT tc.* FROM treasurry_challan AS tc WHERE tc.t_type=60 AND tc.execute_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
        }

     //Part 9 //Note-61
        public function developmentdeposite($date){
         $start_date=$date['start_date'];
         $end_date=$date['end_date'];
         $sql = "SELECT tc.* FROM treasurry_challan AS tc WHERE tc.t_type=61 AND tc.execute_date  between '$start_date' AND '$end_date'";
         $query = $this->db->query($sql);
         return $query->result();
        }

      //Part 9 //Note-62
        public function ictdeposite($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT tc.* FROM treasurry_challan AS tc WHERE tc.t_type=62 AND tc.execute_date  between '$start_date' AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
        }

      //Part 9 //Note-63
        public function healthdeposite($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
         $sql = "SELECT tc.* FROM treasurry_challan AS tc WHERE tc.t_type=63 AND tc.execute_date  between '$start_date' AND '$end_date'";
         $query = $this->db->query($sql);
         return $query->result();
        }

        //Part 9 //Note-64
        public function environmentaldeposite($date){
         $start_date=$date['start_date'];
         $end_date=$date['end_date'];
         $sql = "SELECT tc.* FROM treasurry_challan AS tc WHERE tc.t_type=64 AND tc.execute_date  between '$start_date' AND '$end_date'";
         $query = $this->db->query($sql);
         return $query->result();
        }



	 ////////////////////////////////////////part 11 start/////////////////////////////////

        //Part 11 //Note-67
        public function requestrefundVat($date){
                $start_date=$date['start_date'];
                $end_date=$date['end_date'];
             
                $sql = "SELECT p.* FROM payble_mushak AS p WHERE p.pay_type=67 AND p.pay_date  between '$start_date' AND '$end_date'";
                $query = $this->db->query($sql);
             
                return $query->result();
               }
            
        //Part 11 //Note-68
        public function requestrefundSd($date){
                $start_date=$date['start_date'];
                $end_date=$date['end_date'];
             
                $sql = "SELECT p.* FROM payble_mushak AS p WHERE p.pay_type=68 AND p.pay_date  between '$start_date' AND '$end_date'";
                $query = $this->db->query($sql);
             
                return $query->result();
               }
            


    public function closingsave($data1)
    {
        if($this->db->insert("opening_balance_91",$data1)){
         //    print_r($this->db->last_query());
         //         exit;
            return true;
        }
        return false;
    }

    public function saveNote($data){
      $date_array = explode("-", $data['report_date']);
      $final_date = $date_array['1']."-".$date_array['0'];
      $exist = $this->getNote($final_date, $data['note_no']);
      if(empty($exist)){
      $info=$this->db->insert('report_91_subform', $data);
      return $info;
      }else{return false;}
  }

   /// for save 9.1 all method goes here 
   public function savePart($data){
      $date_array = explode("-", $data['report_date']);
      $final_date = $date_array['1']."-".$date_array['0'];

      $exist = $this->getPart($final_date, $data['part_no']);
      //var_dump($data);
      if(empty($exist)){
         $info=$this->db->insert('report_91_save', $data);
         return $info;
      }else{
         return false;
      }
   
   }


   
   public function getPart($date, $part_no){
      $sql = "SELECT * FROM report_91_save WHERE DATE_FORMAT(report_date, '%m-%Y') = '$date' AND part_no = '$part_no' LIMIT 1";
      $query = $this->db->query($sql);
      return $query->row();
   }

   public function getNote($date, $note_no){
      $sql = "SELECT * FROM report_91_subform WHERE DATE_FORMAT(report_date, '%m-%Y') = '$date' AND note_no = '$note_no' LIMIT 1";
      $query = $this->db->query($sql);
      return $query->row();
  }

}