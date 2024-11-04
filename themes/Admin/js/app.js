function validatePhoneNumber(phoneNumber) {
  try {
    const parsedPhoneNumber = PhoneNumber.parsePhoneNumberFromString(phoneNumber);
    return parsedPhoneNumber.isValid();
  } catch (error) {
    return false;
  }
}