try:
    numerator = int(input("Enter the numerator: "))
    denominator = int(input("Enter the denominator: "))
    result = numerator / denominator
    print (f"The result of the division is: (result)")

except ValueError:
    print("Invalid input. Please enter a valid integer.")
except ZeroDivisionError:
    print("Error: Cannot divide by zero.")
except Exception as e:
    print (f"An unexpected error occurred: (e)")

else:
    print("Division operation completed successfully.")

finally:
    print("Program execution finished.")
