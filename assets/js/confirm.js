function confirmTransfer() {
    let amount = document.querySelector("input[name='amount']").value;
    let from   = document.querySelector("select[name='from'] option:checked").text;
    let to     = document.querySelector("select[name='to'] option:checked").text;

    return confirm("هل تريد تحويل مبلغ " + amount + " من " + from + " إلى " + to + " ؟");
}
