@extends('mobile.mobile-layouts.master')
@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
      <div class="container">
        <div class="card invoice-card shadow">
          <div class="card-body">
            <!-- Download Invoice-->
            <div class="download-invoice text-end mb-3">
                <a class="btn btn-sm btn-primary me-2" href="#"><i class="fa fa-file-pdf-o me-2"></i>PDF</a>
                <a class="btn btn-sm btn-danger" href="#"></i>Pay Now</a>
            </div>
            <!-- Invoice Info-->
            <div class="invoice-info text-end mb-4">
              <h5 class="mb-1">Designing World Inc.</h5>
              <h6>Invoice No. #36A89G</h6>
              <p class="mb-0">Due Date: Nov 16, 2021</p>
            </div>
            <!-- Invoice Table-->
            <div class="invoice-table">
              <div class="table-responsive">
                <table class="table table-bordered caption-top">
                  <caption>List of works</caption>
                  <thead class="table-light">
                    <tr>
                      <th>Sl.</th>
                      <th>Description</th>
                      <th>Unit</th>
                      <th>Q.</th>
                      <th>Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>1</td>
                      <td>Website design and development</td>
                      <td>$120</td>
                      <td>4</td>
                      <td>$480</td>
                    </tr>
                    <tr>
                      <td>2</td>
                      <td>Digital Marketing</td>
                      <td>$80</td>
                      <td>2</td>
                      <td>$160</td>
                    </tr>
                    <tr>
                      <td>3</td>
                      <td>Support</td>
                      <td>$100</td>
                      <td>1</td>
                      <td>$100</td>
                    </tr>
                  </tbody>
                  <tfoot class="table-light">
                    <tr>
                      <td class="text-end" colspan="4">Total:</td>
                      <td class="text-end">$740</td>
                    </tr>
                    <tr>
                      <td class="text-end" colspan="4">VAT (10%):</td>
                      <td class="text-end">$74</td>
                    </tr>
                    <tr>
                      <td class="text-end" colspan="4">Grand Total:</td>
                      <td class="text-end">$814</td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
            <p class="mb-0">Notice: This is auto generated invoice.</p>
          </div>
        </div>
      </div>
    </div>
    <!-- Footer Nav-->
@endsection
